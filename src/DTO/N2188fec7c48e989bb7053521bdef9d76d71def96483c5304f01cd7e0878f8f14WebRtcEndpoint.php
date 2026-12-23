<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14EndpointType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14WebRtcEndpoint extends DTO
{
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14EndpointType $type;

    public string $displayName;

    #[Length(min: 1)]
    public string $identity;
}
