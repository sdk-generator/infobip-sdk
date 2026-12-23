<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    KakaoChinguOutboundItemListFreeFormContentButtons, KakaoChinguOutboundItemListFreeFormContentItemList
};
use \InfobipSDK\Enums\KakaoChinguOutboundContentType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguOutboundItemListFreeFormContent extends DTO
{
    #[Required]
    public KakaoChinguOutboundContentType $type;

    #[Items(min: 1, max: 2)]
    public KakaoChinguOutboundItemListFreeFormContentButtons $buttons;

    public LongDescriptionCoupon $coupon;

    #[Length(min: 1, max: 20)]
    public string $header;

    #[Items(min: 3, max: 5)]
    public KakaoChinguOutboundItemListFreeFormContentItemList $itemList;
}
