<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RoadsideAssistanceInboundContentType;
use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class RoadsideAssistanceStatusInboundContent extends DTO
{
    public RoadsideAssistanceInboundContentType $type;

    #[Wire('status')]
    public const string STATUS = 'SATELLITE_UNAVAILABLE';
}
