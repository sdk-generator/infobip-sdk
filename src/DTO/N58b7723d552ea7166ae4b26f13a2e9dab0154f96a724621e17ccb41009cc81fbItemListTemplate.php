<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbItemListTemplateButtons,
    N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbItemListTemplateWideList
};
use \InfobipSDK\Enums\N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbBrandMessagesTemplateTypes;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbItemListTemplate extends DTO
{
    #[Required]
    public N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbBrandMessagesTemplateTypes $type;

    #[Items(min: 1, max: 2)]
    public N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbItemListTemplateButtons $buttons;

    public N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbWideAndVideoTemplateCoupon $coupon;

    #[Length(min: 1, max: 20)]
    public string $header;

    public N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbMainItemListElement $wide;

    #[Items(min: 2, max: 4)]
    public N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbItemListTemplateWideList $wideList;
}
