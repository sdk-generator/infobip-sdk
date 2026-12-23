<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\CarouselContainer2Contents;
use \InfobipSDK\Enums\LineNotificationContainerType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class CarouselContainer2 extends DTO
{
    #[Required]
    public LineNotificationContainerType $type;

    #[Items(min: 1, max: 10)]
    public CarouselContainer2Contents $contents;
}
