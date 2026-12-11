<?php

declare(strict_types=1);

namespace InfobipSDK\Responses\Errors\Camara\KycMatch\V03\MatchResource;

final class PostStatus404Response extends \SDKGenerator\Runtime\DTO
{
    /**
     * Error code.
     */
    public \InfobipSDK\Enums\Code\ResourcePostStatus404Enum $code;
    /**
     * Detailed error message.
     */
    public \InfobipSDK\Enums\Message\ResourcePostStatus404Enum $message;
    /**
     * HTTP status code.
     */
    public \InfobipSDK\Enums\Status\PostStatus404Enum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => is_string($value) ? $this->code = \InfobipSDK\Enums\Code\ResourcePostStatus404Enum::from($value) : parent::assignMember($name, $value),
            'message' => is_string($value) ? $this->message = \InfobipSDK\Enums\Message\ResourcePostStatus404Enum::from($value) : parent::assignMember($name, $value),
            'status' => is_int($value) ? $this->status = \InfobipSDK\Enums\Status\PostStatus404Enum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
