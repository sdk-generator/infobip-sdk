<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\SimpleReport;

use \InfobipSDK\Enums\SimpleReport\MessageType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Message extends DTO
{
    #[RequestOnly]
    public string $text;

    #[RequestOnly]
    public MessageType $type;
}
