<?php

namespace Core\Views;

use Core\App\DataStores\PathsManager;
use Core\Exceptions\ViewException;
use Core\Facades\App;
use Core\Routing\Objects\Response;
use Twig\Error\Error as TwigError;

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
        protected array $props = [],
    ) {}

    /**
     * Twig template name relative to the loader root, ex. `auth/pages/login.twig.html`.
     *
     * Twig always uses `/` in template names regardless of OS.
     */
    private function templateName(): string
    {
        return str_replace('.', '/', $this->template) . '.twig.html';
    }

    /**
     * @throws ViewException
     */
    public function render(): Response
    {
        try {
            $html = App::twig()->render($this->templateName(), $this->props);
        }
        // Base class of LoaderError (missing template), SyntaxError and RuntimeError.
        catch(TwigError $e) {
            throw ViewException::from($e, sprintf('Could not render template "%s": %s', $this->template, $e->getMessage()));
        }

        return Response::ok()
            ->addHeader('Content-Type', 'text/html')
            ->addHeader('charset', 'utf-8')
            ->body($html);
    }
}