<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RoadsideAssistanceRequestInboundContent\Request;
use \InfobipSDK\DTOs\Webhooks\ReceiveMessagesAppleMfbIncomingMessages\Post\Location;
use \InfobipSDK\Enums\RoadsideAssistanceInboundContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RoadsideAssistanceRequestInboundContent extends DTO
{
    public RoadsideAssistanceInboundContentType $type;

    #[Required]
    public Location $location;

    #[Required]
    public Request $request;
}
