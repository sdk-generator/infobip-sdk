<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoChinguOutboundImageFreeFormContent\Buttons;
use \InfobipSDK\DTOs\CarouselCommerceFreeFormElementAttachment\Image;
use \InfobipSDK\Enums\KakaoChinguOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguOutboundImageFreeFormContent extends DTO
{
    #[Required]
    public KakaoChinguOutboundContentType $type;

    public Buttons $buttons;

    public Coupon $coupon;

    #[Required]
    public Image $image;

    #[Required, Length(min: 0, max: 1300)]
    public string $text;
}
