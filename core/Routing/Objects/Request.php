<?php

namespace Core\Routing\Objects;

use Core\Contracts\Arrayable;
use Core\Exceptions\FileException;
use Core\Routing\Enums\Method;
use Core\Routing\Enums\UploadStatusCode;

final class Request implements Arrayable
{
    protected static Request $instance;

    public readonly Session $session;

    /**
     * @param string $host Hostname (domain) of the request.
     * @param string $uri Everything after the hostname, with query parameters stripped.
     * @param Method $method Which HTTP verb this request used.
     * @param string|null $userAgent The request's user-agent string.
     * @param array<string>|null $accepts List of accepted response types, such as `application/json`, in order of most to least preferred.
     * @param array<string, string> $headers The request's headers.
     * @param array<string, string> $params The request's parameters (GET).
     * @param array $cookies The request's cookies.
     * @param array $form The request's form parameters (POST).
     * @param array<string, FileUpload|FileUpload[]> $files Uploaded files by field name, a list for `name[]` fields.
     */
    public function __construct(
        public readonly string  $host = 'localhost',
        public readonly string  $uri = '/',
        public readonly Method  $method = Method::GET,
        public readonly ?string $userAgent = null,
        public readonly ?array  $accepts = null,
        public readonly array   $headers = [],
        public readonly array   $params = [],
        public readonly array   $cookies = [],
        public readonly array   $form = [],
        public readonly array   $files = [],
        ?Session                $session = null,
    ) {
        $this->session = $session ?? Session::instance();
    }

    /**
     * Singleton Request instance populated with data from PHP's superglobals.
     *
     * @return self
     * @throws FileException
     */
    public static function current(): self
    {
        // todo: this currently doesn't capture anything from $_POST because I haven't tinkered with it yet
        if(! isset(self::$instance))
        {
             self::$instance = new self(
                 host: $_SERVER['HTTP_HOST'],
                 uri: parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH),
                 method: Method::tryFrom(strtolower($_SERVER['REQUEST_METHOD'])) ?? Method::UNSUPPORTED,
                 userAgent: $_SERVER['HTTP_USER_AGENT'] ?? null,
                 accepts: explode(',', $_SERVER['HTTP_ACCEPT'] ?? '') ?: null,
                 headers: self::getHeaders(),
                 params: $_GET,
                 cookies: $_COOKIE,
                 form: $_POST,
                 files: self::getFileUploadObjects(),
                 session: Session::instance()
             );
        }

        return self::$instance;
    }

    /**
     * Finds the Request's preferred content type from a list of options.
     *
     * @param array $options Which options to look for.
     * @return string|null The most preffered option, or null if none matched.
     */
    public function preferredContentType(array $options): ?string
    {
        foreach($this->accepts as $option) {
            if(in_array($option, $options)) {
                return $option;
            }
        }

        return null;
    }

    private static function getHeaders(): array
    {
        $headers = [];

        foreach($_SERVER as $key => $value) {
            if(! str_starts_with($key, 'HTTP_')) {
                continue;
            }

            $headers[self::normalizeHeaderKey($key, stripHtmlPrefix: true)] = $value;
        }

        // These aren't prefixed with HTTP_
        foreach (['CONTENT_TYPE', 'CONTENT_LENGTH'] as $key) {
            if (isset($_SERVER[$key])) {
                $headers[self::normalizeHeaderKey($key, stripHtmlPrefix: false)] = $_SERVER[$key];
            }
        }

        return $headers;
    }

    private static function normalizeHeaderKey(string $key, bool $stripHtmlPrefix): string
    {
        $offset = $stripHtmlPrefix ? 5 : 0;
        return substr($key, $offset)
                |> (fn($x) => str_replace('_', '-', $x))
                |> strtolower(...);
    }

    /**
     * Turns the $_FILES superglobal into an array of typed FileUpload objects.
     *
     * @return array<string, FileUpload|FileUpload[]>
     *
     * @throws FileException When at least one of the files uploaded is missing on disk.
     */
    private static function getFileUploadObjects(): array
    {
        $fileUploadObjects = [];
        foreach($_FILES as $name => $fileData)
        {
            if(! is_array($fileData['tmp_name'])) {
                $fileUploadObjects[$name] = FileUpload::make($fileData['tmp_name'], UploadStatusCode::from($fileData['error']));
                continue;
            }

            $fileUploadObjects[$name] = [];
            foreach($fileData['tmp_name'] as $i => $path) {
                $fileUploadObjects[$name][] = FileUpload::make($path, UploadStatusCode::from($fileData['error'][$i]));
            }
        }
        return $fileUploadObjects;
    }

    /**
     * @return array<string,mixed>
     */
    public function toArray(): array
    {
        return [
            'host' => $this->host,
            'uri' => $this->uri,
            'method' => $this->method->value,
            'userAgent' => $this->userAgent,
            'accepts' => $this->accepts,
            'headers' => $this->headers,
            'params' => $this->params,
            'cookies' => $this->cookies,
            'session' => $this->session->toArray(),
        ];
    }
}