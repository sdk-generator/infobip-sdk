<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\AppleMfbInboundAuthContent\Context;
use \InfobipSDK\Enums\AppleMfbInboundAuthContentType;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundRoadsideAssistanceContent extends DTO
{
    #[Required]
    public AppleMfbInboundAuthContentType $type;

    #[Required]
    public Context $context;

    #[Discriminator('type', ['LOCATION' => RoadsideAssistanceLocationInboundContent::class, 'REQUEST' => RoadsideAssistanceRequestInboundContent::class, 'STATUS' => RoadsideAssistanceStatusInboundContent::class, 'TEXT' => RoadsideAssistanceTextInboundContent::class]), Required]
    public RoadsideAssistanceLocationInboundContent|RoadsideAssistanceRequestInboundContent|RoadsideAssistanceStatusInboundContent|RoadsideAssistanceTextInboundContent $rsaContent;
}
