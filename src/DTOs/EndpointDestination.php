<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EndpointDestinationAllowedTimeWindows;
use \InfobipSDK\Enums\DestinationType2;
use \SDKRuntime\Attributes\{Discriminator, Format, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"connectTimeout":{"exclusiveMinimum":0}}}')]
final class EndpointDestination extends DTO
{
    #[Format('int32'), Range(min: 1, max: 100)]
    public int $priority;

    #[Required]
    public DestinationType2 $type;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $weight;

    public EndpointDestinationAllowedTimeWindows $allowedTimeWindows;

    #[Format('int32'), Range(min: 0)]
    public int $connectTimeout;

    public Recording2 $recording;

    #[Discriminator('type', ['PHONE' => CallRoutingPhoneEndpoint::class, 'SIP' => CallRoutingSipEndpoint::class, 'VIBER' => CallRoutingViberEndpoint::class, 'WEBRTC' => WebRTCEndpoint2::class, 'WEBSOCKET' => WebSocketEndpoint::class, 'WHATSAPP' => CallRoutingWhatsAppEndpoint::class])]
    public CallRoutingPhoneEndpoint|CallRoutingSipEndpoint|CallRoutingViberEndpoint|CallRoutingWhatsAppEndpoint|WebRTCEndpoint2|WebSocketEndpoint $value;
}
