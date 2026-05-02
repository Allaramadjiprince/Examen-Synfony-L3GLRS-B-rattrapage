<?php

namespace App\Model;

class ServiceResult
{
    private bool $success;
    private mixed $data;
    private ?string $errorMessage;

    public function __construct(bool $success, mixed $data = null, ?string $errorMessage = null)
    {
        $this->success = $success;
        $this->data = $data;
        $this->errorMessage = $errorMessage;
    }

    public static function ok(mixed $data = null): self
    {
        return new self(true, $data);
    }

    public static function fail(string $errorMessage): self
    {
        return new self(false, null, $errorMessage);
    }

    public function isSuccess(): bool { return $this->success; }
    public function getData(): mixed { return $this->data; }
    public function getErrorMessage(): ?string { return $this->errorMessage; }
}