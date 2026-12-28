<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Callrouting\Resource1\Routes\Get\Recording;
use \InfobipSDK\Enums\Callrouting\Resource1\Routes\Get\DestinationType;
use \SDKRuntime\Attributes\{Discriminator, Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class EndpointDestinationResponse extends DTO
{
    #[Required]
    public DestinationType $type;

    #[Format('int32'), Range(min: 1)]
    public int $connectTimeout;

    public Recording $recording;

    #[Discriminator('type', ['PHONE' => CallRoutingPhoneEndpoint::class, 'SIP' => CallRoutingSipEndpoint::class, 'VIBER' => CallRoutingViberEndpoint::class, 'WEBRTC' => WebRTCEndpoint::class, 'WEBSOCKET' => WebSocketEndpoint::class, 'WHATSAPP' => CallRoutingWhatsAppEndpoint::class]), Required]
    public CallRoutingPhoneEndpoint|CallRoutingSipEndpoint|CallRoutingViberEndpoint|CallRoutingWhatsAppEndpoint|WebRTCEndpoint|WebSocketEndpoint $value;
}
