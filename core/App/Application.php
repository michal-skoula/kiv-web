<?php

namespace Core\App;

use Core\App\DataStores\PathsManager;
use Core\Exceptions\ApplicationException;
use Core\Facades\App as AppFacade;
use Core\Logging\Logger;
use Core\Logging\LogLevel;
use Core\Routing\Contracts\Middleware;
use Core\Routing\Objects\Router;
use Core\Routing\Objects\Session;
use Dotenv\Dotenv;
use PDOException;
use Pdo\Sqlite;
use Throwable;
use Twig\Environment;
use Twig\Extension\DebugExtension;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFunction;
use ValueError;

final readonly class Application
{
    /**
     * What environment the application is in.
     *
     * Example: `production`, `local`.
     *
     * @var string
     */
    public string $environment;

    /**
     * Middleware ran on every request.
     *
     * @var array<class-string<Middleware>|Middleware>
     */
    public array $defaultMiddleware;

    /**
     * Connected database instance.
     *
     * @var Sqlite
     */
    public SQLite $db;

    /**
     * Configured logger.
     *
     * @var Logger
     */
    public Logger $logger;

    /**
     * Application router.
     *
     * @var Router
     */
    public Router $router;

    /**
     * Storage object for application paths.
     *
     * @var PathsManager
     */
    public PathsManager $paths;

    /**
     * Configured Twig environment, or null if the app has no templates directory.
     *
     * @var Environment
     */
    public Environment $twig;

    /**
     * Builds the application and initializes facades.
     *
     * @param PathsManager $paths
     * @param array<string, string> $customEnv Add or override environment variables outside of .env.
     * @param array<class-string<Middleware>|Middleware> $defaultMiddleware Middleware added to every route by default.
     * Pass a class name, or an instance when the middleware needs constructor arguments.
     *
     * @throws ApplicationException
     */
    public static function bootstrap(
        PathsManager $paths,
        array        $customEnv = [],
        array        $defaultMiddleware = [],
    ): void
    {
        date_default_timezone_set('Europe/Prague');

        $application = new self($paths,$customEnv, $defaultMiddleware);
        session_start();

        AppFacade::initialize($application);
    }

    /**
     * Builds the application instance.
     *
     * @throws ApplicationException
     */
    public function __construct(
        PathsManager $paths,
        array        $customArgs = [],
        array        $defaultMiddleware = [],
    ) {
        $this->paths = $paths;
        $this->defaultMiddleware = $defaultMiddleware;

        $this->bootstrapEnv($customArgs);
        $this->bootstrapLogger();
        $this->bootstrapDb();
        $this->bootstrapTemplating();
    }

    /**
     * @throws ApplicationException
     */
    private function bootstrapDb(): void
    {
        try {
            $conn = new Sqlite("sqlite:{$this->paths->root()}/{$_ENV['DB_PATH']}");

            // This makes PDO throw a PDOException on failure.
            // @see https://www.php.net/manual/en/pdo.error-handling.php
            $conn->setAttribute(Sqlite::ATTR_ERRMODE, Sqlite::ERRMODE_EXCEPTION);
            // Makes PDO return a key => value array, ex. `[id => 1]` instead of the weird default.
            // @see https://www.php.net/manual/en/pdo.constants.fetch-modes.php
            $conn->setAttribute(Sqlite::ATTR_DEFAULT_FETCH_MODE, Sqlite::FETCH_ASSOC);
            // Enables enforcing foreign keys
            $conn->exec('PRAGMA foreign_keys = ON');

            $this->db = $conn;
            $this->logger->info("SQLite database connected successfully.");
        }
        catch(PDOException $e) {
            $this->logger->error($e->getMessage());
            throw ApplicationException::from($e);
        }
    }

    /**
     * @param array $customEnv Env KEY=value pairs passed via Application bootstrapper.
     *
     * @throws ApplicationException
     */
    private function bootstrapEnv(array $customEnv): void
    {
        try {
            $dotenv = Dotenv::createMutable($this->paths->root());
            $dotenv->load();
        } catch (Throwable $e) {
            throw ApplicationException::from($e, 'Couldn\'t find sqlite file.');
        }


        // This will override existing .env values.
        foreach ($customEnv as $key => $value) {
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }

        $this->environment = $_ENV['APP_ENV'] ?? 'production';
    }

    /**
     * @throws ApplicationException
     */
    private function bootstrapLogger(): void
    {
        try {
            $logLevel = LogLevel::from($_ENV['LOG_LEVEL']);
        } catch (ValueError $e) {
            throw ApplicationException::from($e, 'Invalid LOG_LEVEL environment variable.');
        }

        $this->logger = new Logger($logLevel);
    }

    /**
     * @throws ApplicationException
     */
    private function bootstrapTemplating(): void
    {
        try {
            $templatesPath = $this->paths->getTemplatesDir();
        } catch(ApplicationException) {
            // Templates aren't configured, skip bootstrapping
            return;
        }

        if(! is_dir($templatesPath)) {
            throw new ApplicationException("Templates directory isn't.");
        }

        $debug = filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOL);

        $loader = new FilesystemLoader($this->paths->getTemplatesDir());
        $twig = new Environment($loader, [
            'debug' => $debug,
            // Throw on undefined variables instead of silently rendering an empty string.
            'strict_variables' => $debug,
        ]);

        // Enables {{ dump(var) }} in templates.
        if($debug) {
            $twig->addExtension(new DebugExtension());
        }

        $twig->addFunction(new TwigFunction('flash', fn(string $key) =>
            Session::instance()->get($key)));
        $twig->addFunction(new TwigFunction('error', fn(string $field) =>
            Session::instance()->get(Session::ERRORS, [])[$field] ?? null));
        $twig->addFunction(new TwigFunction('old', fn(string $field) =>
            Session::instance()->get(Session::OLD_INPUT, [])[$field] ?? null));

        $this->twig = $twig;
    }

    /**
     * **IMPORTANT** Must run after the Application is fully initialized.
     *
     * @throws ApplicationException
     */
    public function handleHttpRequest(): never
    {
        if(! file_exists($this->paths->getRoutesFile())) {
            $this->logger->critical("App doesn't have a routes file configured but is attempting to handle HTTP requests.");
            echo "Error 500";
            exit(1);
        }

        $this->router = new Router();

        // Loads in all `Route::` definitions.
        require_once $this->paths->getRoutesFile();

        $this->logger->info("Router is listening for HTTP requests.");

        $response = $this->router->handleRequest();

        $response->send();
    }
}