<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UrlMediaCarouselCardArray;
use \InfobipSDK\Enums\MediaCarouselActionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UrlMediaCarouselAction extends DTO
{
    #[Required]
    public MediaCarouselActionType $type;

    #[Required, Length(min: 2, max: 10)]
    public UrlMediaCarouselCardArray $cards;
}
