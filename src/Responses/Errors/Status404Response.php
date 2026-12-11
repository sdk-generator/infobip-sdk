<?php

declare(strict_types=1);

namespace InfobipSDK\Responses\Errors;

final class Status404Response extends \SDKGenerator\Runtime\DTO
{
    /**
     * Error code.
     */
    public \InfobipSDK\Enums\Code\ErrorsStatus404Enum $code;
    /**
     * Detailed error message.
     */
    public \InfobipSDK\Enums\Message\ErrorsStatus404Enum $message;
    /**
     * HTTP status code.
     */
    public \InfobipSDK\Enums\Status\PostStatus404Enum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => is_string($value) ? $this->code = \InfobipSDK\Enums\Code\ErrorsStatus404Enum::from($value) : parent::assignMember($name, $value),
            'message' => is_string($value) ? $this->message = \InfobipSDK\Enums\Message\ErrorsStatus404Enum::from($value) : parent::assignMember($name, $value),
            'status' => is_int($value) ? $this->status = \InfobipSDK\Enums\Status\PostStatus404Enum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
