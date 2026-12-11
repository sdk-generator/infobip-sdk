<?php

declare(strict_types=1);

namespace InfobipSDK\Responses\Errors\Camara\NumberRecycling\V02\Check;

final class PostStatus400Response extends \SDKGenerator\Runtime\DTO
{
    /**
     * Error code.
     */
    public \InfobipSDK\Enums\Code\PostStatus400Enum $code;
    /**
     * Detailed error message.
     */
    public \InfobipSDK\Enums\Message\PostStatus400Enum $message;
    /**
     * HTTP status code.
     */
    public \InfobipSDK\Enums\Status\ErrorsStatus400Enum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => is_string($value) ? $this->code = \InfobipSDK\Enums\Code\PostStatus400Enum::from($value) : parent::assignMember($name, $value),
            'message' => is_string($value) ? $this->message = \InfobipSDK\Enums\Message\PostStatus400Enum::from($value) : parent::assignMember($name, $value),
            'status' => is_int($value) ? $this->status = \InfobipSDK\Enums\Status\ErrorsStatus400Enum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
