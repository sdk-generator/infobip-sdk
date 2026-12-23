<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbImageTemplateButtons;
use \InfobipSDK\Enums\N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbBrandMessagesTemplateTypes;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbImageTemplate extends DTO
{
    #[Required]
    public N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbBrandMessagesTemplateTypes $type;

    public N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbImageTemplateButtons $buttons;

    public N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbGeneralTemplateCoupon $coupon;

    public N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbImage $image;

    #[Length(min: 1, max: 1300)]
    public string $text;
}
