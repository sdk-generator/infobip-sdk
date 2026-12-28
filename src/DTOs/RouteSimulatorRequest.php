<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class RouteSimulatorRequest extends DTO
{
    #[Discriminator('type', ['PHONE' => SimulatorPhoneEndpoint::class, 'SIP' => SimulatorSipEndpoint::class, 'WEBRTC' => SimulatorWebRTCEndpoint::class, 'WHATSAPP' => SimulatorWhatsAppEndpoint::class]), Required]
    public SimulatorPhoneEndpoint|SimulatorSipEndpoint|SimulatorWebRTCEndpoint|SimulatorWhatsAppEndpoint $endpoint;

    #[Required, Length(min: 1)]
    public string $to;

    public bool $useDisabledRoutes;
}
