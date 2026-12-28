<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SubItemListElementArray;
use \InfobipSDK\Collections\ItemListTemplate\Buttons;
use \InfobipSDK\Enums\BrandMessagesTemplateTypes;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ItemListTemplate extends DTO
{
    #[Required]
    public BrandMessagesTemplateTypes $type;

    #[Length(min: 1, max: 2)]
    public Buttons $buttons;

    public WideAndVideoTemplateCoupon $coupon;

    #[Required, Length(min: 1, max: 20)]
    public string $header;

    #[Required]
    public MainItemListElement $wide;

    #[Required, Length(min: 2, max: 4)]
    public SubItemListElementArray $wideList;
}
