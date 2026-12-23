<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbGetTemplateResponse extends DTO
{
    #[Required]
    public string $name;

    #[Discriminator('type', ['IMAGE' => N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbImageTemplate::class, 'IMAGE_WIDE' => N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbImageWideTemplate::class, 'ITEM_LIST' => N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbItemListTemplate::class, 'TEXT' => N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbTextTemplate::class]), Required]
    public N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbImageTemplate|N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbImageWideTemplate|N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbItemListTemplate|N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbTextTemplate $templateContent;
}
