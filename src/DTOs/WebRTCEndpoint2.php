<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\EndpointType2;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WebRTCEndpoint2 extends DTO
{
    #[Required]
    public EndpointType2 $type;

    #[Length(min: 1)]
    public string $identity;
}
