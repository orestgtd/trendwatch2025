<?php

declare(strict_types=1);

/**
 * App\Foundation
 *
 * Language-level primitives and control-flow abstractions.
 * These types are domain-agnostic and may be used in any layer.
 */

namespace App\Foundation;

/**
 * @template-covariant T
 */
class Result
{
    /** Set only by failure(). A success has no error, so this stays unset. */
    private string $error;

    private function __construct(
        private bool $success,
        private mixed $value = null,
    ) {}

    /**
     * @template V
     * @param V $value
     * @return Result<V>
     */
    public static function success(mixed $value = null): self
    {
        return new self(true, $value);
    }

    /** @return Result<never> */
    public static function failure(string $error): self
    {    
        // Set the error after construction: only a failure carries one,
        // so the constructor doesn't take it.
        $result = new self(false);
        $result->error = $error;
        return $result;
    }

    public function isSuccess(): bool
    {
        return $this->success;
    }

    public function isFailure(): bool
    {
        return !$this->success;
    }

    public function getValue(): mixed
    {
        if (!$this->success) {
            throw new \LogicException('Cannot get value of a failed Result');
        }
        return $this->value;
    }

    public function getError(): ?string
    {
        return $this->isFailure() ? $this->error : null;
    }

    /**
     * Bind: chain another Result-producing function.
     * Like flatMap/then.
     *
     * @template U
     * @param callable(T):Result<U> $fn
     * @return Result<U>
     * 
     */
    public function bind(callable $fn): Result
    {
        return $this->isSuccess()
            ? $fn($this->value)
            : $this;
    }

    /**
     * Map: transform the value inside Result if success.
     *
     * @template U
     * @param callable(T):U $fn
     * @return Result<U>
     */
    public function map(callable $fn): Result {
        return $this->isSuccess()
            ? Result::success($fn($this->value))
            : $this;
    }

    /**
     * Match: fold the Result into one of two values.
     * 
     * @template R
     * @param callable(T):R $onSuccess
     * @param callable(string):R $onFailure
     * @return R
     */
    public function match(callable $onSuccess, callable $onFailure): mixed
    {
        return $this->isSuccess()
            ? $onSuccess($this->value)
            : $onFailure($this->error);
    }

    /**
     * Tap: perform a side-effect on the value if Result is success.
     *
     * @param callable(T):void $fn
     * @return self<T>
     */
    public function onSuccess(callable $fn): self
    {
        if ($this->isSuccess()) {
            $fn($this->value);
        }

        return $this;
    }

    /**
     * Tap: perform a side-effect on the error if Result is failure.
     *
     * @param callable(string):void $fn
     * @return self<T>
     */
    public function onFailure(callable $fn): self
    {
        if ($this->isFailure()) {
            $fn($this->error);
        }

        return $this;
    }
}
