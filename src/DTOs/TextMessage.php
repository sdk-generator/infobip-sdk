<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Type2;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class TextMessage extends DTO
{
    public Type2 $type;

    #[RequestOnly]
    public string $pairedMessageId;

    #[RequestOnly]
    public string $text;

    #[RequestOnly]
    public string $trackingData;
}
