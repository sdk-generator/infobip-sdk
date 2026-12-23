<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{KakaoChinguOutboundItemListVariableContentImageData, StringMap};
use \InfobipSDK\Enums\KakaoChinguOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguOutboundItemListVariableContent extends DTO
{
    #[Required]
    public KakaoChinguOutboundContentType $type;

    public StringMap $buttonData;

    public StringMap $couponData;

    public KakaoChinguOutboundItemListVariableContentImageData $imageData;

    public StringMap $messageData;

    #[Length(min: 0, max: 50)]
    public string $templateCode;
}
