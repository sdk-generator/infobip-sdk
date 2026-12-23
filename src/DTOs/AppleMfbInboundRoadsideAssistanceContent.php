<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Type16;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundRoadsideAssistanceContent extends DTO
{
    public Type16 $type;

    public Context2 $context;

    #[Discriminator('type', ['LOCATION' => RoadsideAssistanceLocationInboundContent::class, 'REQUEST' => RoadsideAssistanceRequestInboundContent::class, 'STATUS' => RoadsideAssistanceStatusInboundContent::class, 'TEXT' => RoadsideAssistanceTextInboundContent::class])]
    public RoadsideAssistanceLocationInboundContent|RoadsideAssistanceRequestInboundContent|RoadsideAssistanceStatusInboundContent|RoadsideAssistanceTextInboundContent $rsaContent;
}
