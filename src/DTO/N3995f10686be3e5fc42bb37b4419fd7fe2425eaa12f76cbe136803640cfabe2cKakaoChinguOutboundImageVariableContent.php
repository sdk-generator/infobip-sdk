<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cKakaoChinguOutboundImageVariabl8be6ce405e6fc25c,
    StringMap
};
use \InfobipSDK\Enums\N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cKakaoChinguOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cKakaoChinguOutboundImageVariableContent extends DTO
{
    #[Required]
    public N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cKakaoChinguOutboundContentType $type;

    public StringMap $buttonData;

    public StringMap $couponData;

    public N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cKakaoChinguOutboundImageVariabl8be6ce405e6fc25c $imageData;

    public StringMap $messageData;

    #[Length(min: 0, max: 50)]
    public string $templateCode;
}
