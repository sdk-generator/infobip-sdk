<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoChinguOutboundTextFreeFormContentButtons;
use \InfobipSDK\Enums\KakaoChinguOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguOutboundTextFreeFormContent extends DTO
{
    #[Required]
    public KakaoChinguOutboundContentType $type;

    public KakaoChinguOutboundTextFreeFormContentButtons $buttons;

    public Coupon $coupon;

    #[Length(min: 0, max: 1300)]
    public string $text;
}
