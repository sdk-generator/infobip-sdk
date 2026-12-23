<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{ItemListTemplateButtons, ItemListTemplateWideList};
use \InfobipSDK\Enums\BrandMessagesTemplateTypes;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class ItemListTemplate extends DTO
{
    #[Required]
    public BrandMessagesTemplateTypes $type;

    #[Items(min: 1, max: 2)]
    public ItemListTemplateButtons $buttons;

    public WideAndVideoTemplateCoupon $coupon;

    #[Length(min: 1, max: 20)]
    public string $header;

    public MainItemListElement $wide;

    #[Items(min: 2, max: 4)]
    public ItemListTemplateWideList $wideList;
}
