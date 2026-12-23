<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoChinguOutboundCommerceFreeFormContentButtons;
use \InfobipSDK\Enums\KakaoChinguOutboundContentType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguOutboundCommerceFreeFormContent extends DTO
{
    #[Required]
    public KakaoChinguOutboundContentType $type;

    #[Length(min: 0, max: 34)]
    public string $additionalContent;

    #[Items(min: 1, max: 2)]
    public KakaoChinguOutboundCommerceFreeFormContentButtons $buttons;

    public CommerceFreeForm $commerce;

    public ShortDescriptionCoupon $coupon;

    public Image2 $image;
}
