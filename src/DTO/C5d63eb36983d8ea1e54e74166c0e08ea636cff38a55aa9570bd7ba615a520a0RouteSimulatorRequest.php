<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class C5d63eb36983d8ea1e54e74166c0e08ea636cff38a55aa9570bd7ba615a520a0RouteSimulatorRequest extends DTO
{
    #[Discriminator('type', ['PHONE' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8SimulatorPhoneEndpoint::class, 'SIP' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8SimulatorSipEndpoint::class, 'WEBRTC' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8SimulatorWebRTCEndpoint::class, 'WHATSAPP' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8SimulatorWhatsAppEndpoint::class]), Required]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8SimulatorPhoneEndpoint|N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8SimulatorSipEndpoint|N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8SimulatorWebRTCEndpoint|N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8SimulatorWhatsAppEndpoint $endpoint;

    #[Required, Length(min: 1)]
    public string $to;

    public bool $useDisabledRoutes;
}
