<?php

namespace Core\Views;

use Core\App\DataStores\PathsManager;
use Core\Exceptions\ViewException;
use Core\Facades\App;
use Throwable;
use Twig\Error\LoaderError;
use Twig\Loader\FilesystemLoader;
use Twig\Loader\LoaderInterface;

class TwigView implements View
{
    /**
     * @param string $template The `.twig.html` template file. Loaded from the Application
     * templates root as set in {@see PathsManager}.
     *
     * Nested views are loaded using dot notation.
     *
     * Example: `auth.pages.login` -> `TEMPLATES_ROOT/auth/pages/login.twig.html`.
     *
     * @param array<string, mixed> $props Key-value pairs that will be passed to the template.
     */
    public function __construct(
        protected string $template,
        protected array $props,
    ) {}

    /**
     * @throws ViewException
     */
    private function getTemplatePath(): string
    {
        $relativePath = str_replace('.', DIRECTORY_SEPARATOR, $this->template . '.twig.html');
        $fullPath = App::paths()->getTemplateFile($relativePath);
        if(! file_exists($fullPath)) {
            throw new ViewException('Template file not found: ' . $fullPath);
        }

        return $fullPath;
    }

    /**
     * @throws ViewException
     */
    private function loadTemplate(): LoaderInterface
    {
        $loader = new FilesystemLoader();
        try {
            $loader->addPath($this->getTemplatePath());
        } catch(Throwable $e) {
            throw ViewException::from($e, sprintf('Could not load template: %s', $e->getMessage()));
        }

        return $loader;
    }

    public function loader()
    {
    }

    public function render(): void
    {
        $d= $this->loadTemplate();
        // TODO: Implement render() method.

        $twig->render($this->props);
    }
}