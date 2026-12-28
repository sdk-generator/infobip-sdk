<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\LineNotificationContainer;

use \InfobipSDK\Collections\LineNotificationContainer\BubbleContainerArray;
use \InfobipSDK\Enums\LineNotificationContainerType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CarouselContainer extends DTO
{
    public LineNotificationContainerType $type;

    #[Required, Length(min: 1, max: 12)]
    public BubbleContainerArray $contents;
}
