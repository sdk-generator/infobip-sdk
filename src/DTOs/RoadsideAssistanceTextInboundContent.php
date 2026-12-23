<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RoadsideAssistanceInboundContentType;
use \SDKRuntime\Attributes\{Format, Length};
use \SDKRuntime\Models\DTO;

final class RoadsideAssistanceTextInboundContent extends DTO
{
    public RoadsideAssistanceInboundContentType $type;

    #[Format('int32')]
    public int $messageNumber;

    #[Length(min: 1)]
    public string $text;
}
