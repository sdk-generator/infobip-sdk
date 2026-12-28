<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AllowedTimeWindowArray;
use \InfobipSDK\DTOs\Callrouting\Resource1\Routes\Get\Recording;
use \InfobipSDK\Enums\Callrouting\Resource1\Routes\Get\DestinationType;
use \SDKRuntime\Attributes\{Discriminator, Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class EndpointDestination extends DTO
{
    #[Format('int32'), Range(min: 1, max: 100)]
    public int $priority;

    #[Required]
    public DestinationType $type;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $weight;

    public AllowedTimeWindowArray $allowedTimeWindows;

    #[Format('int32'), Range(min: 1)]
    public int $connectTimeout;

    public Recording $recording;

    #[Discriminator('type', ['PHONE' => CallRoutingPhoneEndpoint::class, 'SIP' => CallRoutingSipEndpoint::class, 'VIBER' => CallRoutingViberEndpoint::class, 'WEBRTC' => WebRTCEndpoint::class, 'WEBSOCKET' => WebSocketEndpoint::class, 'WHATSAPP' => CallRoutingWhatsAppEndpoint::class]), Required]
    public CallRoutingPhoneEndpoint|CallRoutingSipEndpoint|CallRoutingViberEndpoint|CallRoutingWhatsAppEndpoint|WebRTCEndpoint|WebSocketEndpoint $value;
}
