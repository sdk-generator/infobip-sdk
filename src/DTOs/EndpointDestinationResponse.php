<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\DestinationType2;
use \SDKRuntime\Attributes\{Discriminator, Format, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"connectTimeout":{"exclusiveMinimum":0}}}')]
final class EndpointDestinationResponse extends DTO
{
    #[Required]
    public DestinationType2 $type;

    #[Format('int32'), Range(min: 0)]
    public int $connectTimeout;

    public Recording2 $recording;

    #[Discriminator('type', ['PHONE' => CallRoutingPhoneEndpoint::class, 'SIP' => CallRoutingSipEndpoint::class, 'VIBER' => CallRoutingViberEndpoint::class, 'WEBRTC' => WebRTCEndpoint2::class, 'WEBSOCKET' => WebSocketEndpoint::class, 'WHATSAPP' => CallRoutingWhatsAppEndpoint::class])]
    public CallRoutingPhoneEndpoint|CallRoutingSipEndpoint|CallRoutingViberEndpoint|CallRoutingWhatsAppEndpoint|WebRTCEndpoint2|WebSocketEndpoint $value;
}
