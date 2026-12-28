<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallsMessageContentType;
use \SDKRuntime\Models\DTO;

final class CallsTextMessageContent extends DTO
{
    public CallsMessageContentType $type;

    public bool $canBeInterrupted;

    public string $text;
}
