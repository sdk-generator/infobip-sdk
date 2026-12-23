<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\CarouselFlexContainerContents;
use \InfobipSDK\Enums\LineNotificationContainerType;
use \SDKRuntime\Models\DTO;

final class CarouselFlexContainer extends DTO
{
    public LineNotificationContainerType $type;

    public CarouselFlexContainerContents $contents;
}
