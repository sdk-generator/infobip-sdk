<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2;

/**
 * StatusCodeResponse
 */
final class StatusCodeResponse extends \SDKGenerator\Runtime\DTO
{
    public string $message;
    public \InfobipSDK\Enums\StatusCodeEnum $statusCode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'message' => is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            'statusCode' => is_string($value) ? $this->statusCode = \InfobipSDK\Enums\StatusCodeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
