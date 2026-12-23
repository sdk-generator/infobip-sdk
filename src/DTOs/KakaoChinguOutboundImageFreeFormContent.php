<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoChinguOutboundImageFreeFormContentButtons;
use \InfobipSDK\Enums\KakaoChinguOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguOutboundImageFreeFormContent extends DTO
{
    #[Required]
    public KakaoChinguOutboundContentType $type;

    public KakaoChinguOutboundImageFreeFormContentButtons $buttons;

    public Coupon $coupon;

    public Image2 $image;

    #[Length(min: 0, max: 1300)]
    public string $text;
}
