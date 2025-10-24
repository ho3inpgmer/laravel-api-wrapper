<?php

namespace Ho3inpgmer\ApiWrapper;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\JsonResponse;

class ApiResponse implements Responsable
{
    protected bool $ok = true;
    protected string|null $message = 'عملیات با موفقیت انجام شد';
    protected mixed $data = [];
    protected array $errors = [];
    protected int $status = 200;
    protected array $extra = [];
    protected bool $includeData = true;
    protected bool $includeErrors = true;

    public static function success(mixed $data = [], string|null $message = null, int $status = 200): self
    {
        $instance = new self();
        $instance->data = $data;
        $instance->message = $message ?? config('api-wrapper.default_success_message', $instance->message);
        $instance->status = $status;
        return $instance;
    }

    public static function error(array|string $errors = [], int $status = 422, string|null $message = null): self
    {
        $instance = new self();
        $instance->ok = false;
        $instance->status = $status;
        $instance->message = $message ?? config('api-wrapper.default_error_message', 'خطا در انجام عملیات');
        $instance->errors = is_string($errors) ? [$errors] : $errors;
        return $instance;
    }

    public function withoutMessage(): self
    {
        $this->message = null;
        return $this;
    }

    public function withoutData(): self
    {
        $this->includeData = false;
        return $this;
    }

    public function withoutErrors(): self
    {
        $this->includeErrors = false;
        return $this;
    }

    public function withStatus(int $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function add(string $key, mixed $value): self
    {
        $this->extra[$key] = $value;
        return $this;
    }

    public function toResponse($request): JsonResponse
    {
        $response = ['ok' => $this->ok];

        if (!empty($this->message)) {
            $response['message'] = $this->message;
        }

        if ($this->ok && $this->includeData) {
            $response['data'] = $this->data;
        } elseif (!$this->ok && $this->includeErrors) {
            $response['errors'] = $this->errors;
        }

        return response()->json(array_merge($response, $this->extra), $this->status);
    }
}
