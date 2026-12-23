<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoChinguOutboundImageWideFreeFormContentButtons;
use \InfobipSDK\Enums\KakaoChinguOutboundContentType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguOutboundImageWideFreeFormContent extends DTO
{
    #[Required]
    public KakaoChinguOutboundContentType $type;

    #[Items(min: 1, max: 2)]
    public KakaoChinguOutboundImageWideFreeFormContentButtons $buttons;

    public LongDescriptionCoupon $coupon;

    public Image2 $image;

    #[Length(min: 0, max: 76)]
    public string $text;
}
