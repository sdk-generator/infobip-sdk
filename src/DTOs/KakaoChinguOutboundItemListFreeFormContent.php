<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ItemListElementArray;
use \InfobipSDK\Collections\KakaoChinguOutboundItemListFreeFormContent\Buttons;
use \InfobipSDK\Enums\KakaoChinguOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguOutboundItemListFreeFormContent extends DTO
{
    #[Required]
    public KakaoChinguOutboundContentType $type;

    #[Length(min: 1, max: 2)]
    public Buttons $buttons;

    public LongDescriptionCoupon $coupon;

    #[Required, Length(min: 1, max: 20)]
    public string $header;

    #[Required, Length(min: 3, max: 5)]
    public ItemListElementArray $itemList;
}
