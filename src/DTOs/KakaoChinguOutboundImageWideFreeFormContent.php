<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoChinguOutboundImageWideFreeFormContent\Buttons;
use \InfobipSDK\DTOs\CarouselCommerceFreeFormElementAttachment\Image;
use \InfobipSDK\Enums\KakaoChinguOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguOutboundImageWideFreeFormContent extends DTO
{
    #[Required]
    public KakaoChinguOutboundContentType $type;

    #[Length(min: 1, max: 2)]
    public Buttons $buttons;

    public LongDescriptionCoupon $coupon;

    #[Required]
    public Image $image;

    #[Required, Length(min: 0, max: 76)]
    public string $text;
}
