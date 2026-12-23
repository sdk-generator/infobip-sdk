<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CarouselContainerContents;
use \InfobipSDK\Enums\LineNotificationContainerType;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class CarouselContainer extends DTO
{
    public LineNotificationContainerType $type;

    #[Items(min: 1, max: 12)]
    public CarouselContainerContents $contents;
}
