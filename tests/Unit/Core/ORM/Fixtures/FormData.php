<?php

namespace Tests\Unit\Core\ORM\Fixtures;

use Core\ORM\Contracts\ModelPropertySerializable;

final readonly class FormData implements ModelPropertySerializable
{
    public function __construct(
        public string $name,
        public int $age,
        public string $email,
        public ?string $message,
    ) {}

    public function serializeProperty(): string
    {
        return json_encode([
            'name' => $this->name,
            'age' => $this->age,
            'email' => $this->email,
            'message' => $this->message ?? null,
        ]);
    }

    public static function deserializeProperty(string $value): self
    {
        $data = json_decode($value, associative: true);

        return new self(
            $data['name'],
            $data['age'],
            $data['email'],
            $data['message']
        );
    }
}