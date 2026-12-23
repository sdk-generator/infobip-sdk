<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CarouselFlexContainerContents;
use \InfobipSDK\Enums\ContainerType;
use \SDKRuntime\Models\DTO;

final class CarouselFlexContainer extends DTO
{
    public ContainerType $type;

    public CarouselFlexContainerContents $contents;
}
