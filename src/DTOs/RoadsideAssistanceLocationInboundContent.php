<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RoadsideAssistanceInboundContentType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class RoadsideAssistanceLocationInboundContent extends DTO
{
    public RoadsideAssistanceInboundContentType $type;

    #[Required]
    public Altitude $altitude;

    #[Required, Format('int32')]
    public int $messageNumber;

    #[Required]
    public Position $position;

    #[Required]
    public Radius $radius;
}
