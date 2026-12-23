<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{KakaoChinguOutboundImageVariableContentImageData, StringMap};
use \InfobipSDK\Enums\KakaoChinguOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguOutboundImageVariableContent extends DTO
{
    #[Required]
    public KakaoChinguOutboundContentType $type;

    public StringMap $buttonData;

    public StringMap $couponData;

    public KakaoChinguOutboundImageVariableContentImageData $imageData;

    public StringMap $messageData;

    #[Length(min: 0, max: 50)]
    public string $templateCode;
}
