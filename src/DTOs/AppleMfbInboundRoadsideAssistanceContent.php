<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AppleMfbInboundRoadsideAssistanceContentType;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundRoadsideAssistanceContent extends DTO
{
    public AppleMfbInboundRoadsideAssistanceContentType $type;

    public Context2 $context;

    #[Discriminator('type', ['LOCATION' => RoadsideAssistanceLocationInboundContent::class, 'REQUEST' => RoadsideAssistanceRequestInboundContent::class, 'STATUS' => RoadsideAssistanceStatusInboundContent::class, 'TEXT' => RoadsideAssistanceTextInboundContent::class])]
    public RoadsideAssistanceLocationInboundContent|RoadsideAssistanceRequestInboundContent|RoadsideAssistanceStatusInboundContent|RoadsideAssistanceTextInboundContent $rsaContent;
}
