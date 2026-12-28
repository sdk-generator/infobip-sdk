<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoChinguOutboundCommerceFreeFormContent\Buttons;
use \InfobipSDK\DTOs\CarouselCommerceFreeFormElementAttachment\Image;
use \InfobipSDK\Enums\KakaoChinguOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguOutboundCommerceFreeFormContent extends DTO
{
    #[Required]
    public KakaoChinguOutboundContentType $type;

    #[Length(min: 0, max: 34)]
    public string $additionalContent;

    #[Required, Length(min: 1, max: 2)]
    public Buttons $buttons;

    #[Required]
    public CommerceFreeForm $commerce;

    public ShortDescriptionCoupon $coupon;

    #[Required]
    public Image $image;
}
