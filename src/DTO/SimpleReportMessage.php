<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MessagesApiMessageHeaderType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class SimpleReportMessage extends DTO
{
    #[RequestOnly]
    public string $text;

    #[RequestOnly]
    public MessagesApiMessageHeaderType $type;
}
