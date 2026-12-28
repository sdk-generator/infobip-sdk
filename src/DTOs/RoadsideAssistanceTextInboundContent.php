<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RoadsideAssistanceInboundContentType;
use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class RoadsideAssistanceTextInboundContent extends DTO
{
    public RoadsideAssistanceInboundContentType $type;

    #[Required, Format('int32')]
    public int $messageNumber;

    #[Required, Length(min: 1)]
    public string $text;
}
