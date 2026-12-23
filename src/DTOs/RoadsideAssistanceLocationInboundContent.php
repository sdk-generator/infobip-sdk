<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RoadsideAssistanceInboundContentType;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class RoadsideAssistanceLocationInboundContent extends DTO
{
    public RoadsideAssistanceInboundContentType $type;

    public Altitude $altitude;

    #[Format('int32')]
    public int $messageNumber;

    public Position $position;

    public Radius $radius;
}
