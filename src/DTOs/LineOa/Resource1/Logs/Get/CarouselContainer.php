<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\LineOa\Resource1\Logs\Get;

use \InfobipSDK\Collections\LineOa\Resource1\Logs\Get\BubbleContainerArray;
use \InfobipSDK\Enums\ContainerType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CarouselContainer extends DTO
{
    #[Required]
    public ContainerType $type;

    #[Required, Length(min: 1, max: 10)]
    public BubbleContainerArray $contents;
}
