<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Collections\KakaoChinguOutboundImageWideVariableContent\ImageData;
use \InfobipSDK\Enums\KakaoChinguOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguOutboundImageWideVariableContent extends DTO
{
    #[Required]
    public KakaoChinguOutboundContentType $type;

    public StringMap $buttonData;

    public StringMap $couponData;

    public ImageData $imageData;

    public StringMap $messageData;

    #[Required, Length(min: 0, max: 50)]
    public string $templateCode;
}
