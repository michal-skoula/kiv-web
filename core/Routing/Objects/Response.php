<?php

namespace Core\Routing\Objects;

class Response
{
    /**
     * HTTP status code, ex. 200, 301, 404.
     *
     * @var int
     */
    public int $status;

    /**
     * Response headers, ex. `Content-Type: application/json`.
     *
     * @var array<string, string>
     */
    public array $headers = [];

    /**
     * Response cookies.
     *
     * @var array<string, array{value: string, options: array}>
     */
    public array $cookies = [];

    /**
     * Body of the response.
     *
     * @var string|null
     */
    public ?string $body = null;

    /**
     * @param int $status
     * @param string|null $body
     * @param array<string, string> $headers
     */
    public function __construct(int $status = 200, ?string $body = null, array $headers = [], array $cookies = [])
    {
        $this->status = $status;
        $this->body = $body;
        $this->headers = $headers;
        $this->cookies = $cookies;
    }

    public static function ok(?string $body = '🙂👍'): static
    {
        return new static(200, $body);
    }

    public static function created(?string $body = 'Created'): static
    {
        return new static(201, $body);
    }

    public static function unauthorized(?string $body = 'Unauthorized'): static
    {
        return new static(401, $body);
    }

    public static function forbidden(?string $body = 'Forbidden'): static
    {
        return new static(403, $body);
    }

    public static function notFound(?string $body = 'Not Found'): static
    {
        return new static(404, $body);
    }

    public static function serverError(?string $body = 'Internal Server Error'): static
    {
        return new static(500, $body);
    }

    public function status(int $status): static
    {
        $this->status = $status;
        return $this;
    }

    public function body(string $body): static
    {
        $this->body = $body;
        return $this;
    }

    public function addHeader(string $header, string $value): static
    {
        $this->headers[$header] = $value;
        return $this;
    }

    public function setCookie(string $name, string $value, array $options = []): static
    {
        $this->cookies[$name]['value'] = $value;
        $this->cookies[$name]['options'] = $options;
        return $this;
    }

    public static function redirect(string $url, bool $permanent = false): static
    {
        return new static($permanent ? 301 : 302, headers: ['Location' => $url]);
    }

    public function send(): never
    {
        foreach ($this->headers as $header => $value) {
            header("{$header}: {$value}");
        }

        foreach ($this->cookies as $cookie => $data) {
            setcookie($cookie, $data['value'], $data['options']);
        }

        http_response_code($this->status);

        echo $this->body;

        exit(0);
    }
}