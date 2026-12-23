<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8EndpointDestinationAllowedTimeWindows;
use \InfobipSDK\Enums\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8DestinationType;
use \SDKRuntime\Attributes\{Discriminator, Format, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"connectTimeout":{"exclusiveMinimum":0}}}')]
final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8EndpointDestination extends DTO
{
    #[Format('int32'), Range(min: 1, max: 100)]
    public int $priority;

    #[Required]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8DestinationType $type;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $weight;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8EndpointDestinationAllowedTimeWindows $allowedTimeWindows;

    #[Format('int32'), Range(min: 0)]
    public int $connectTimeout;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Recording $recording;

    #[Discriminator('type', ['PHONE' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallRoutingPhoneEndpoint::class, 'SIP' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallRoutingSipEndpoint::class, 'VIBER' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallRoutingViberEndpoint::class, 'WEBRTC' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8WebRTCEndpoint::class, 'WEBSOCKET' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8WebSocketEndpoint::class, 'WHATSAPP' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallRoutingWhatsAppEndpoint::class])]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallRoutingPhoneEndpoint|N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallRoutingSipEndpoint|N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallRoutingViberEndpoint|N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallRoutingWhatsAppEndpoint|N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8WebRTCEndpoint|N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8WebSocketEndpoint $value;
}
