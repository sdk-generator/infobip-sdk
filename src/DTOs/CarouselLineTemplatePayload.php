<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CarouselColumnArray;
use \InfobipSDK\Enums\{AspectRatio, LineTemplatePayloadType};
use \InfobipSDK\Enums\CarouselLineTemplatePayload\ImageSize;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CarouselLineTemplatePayload extends DTO
{
    #[Required]
    public LineTemplatePayloadType $type;

    #[Required, Length(min: 1, max: 10)]
    public CarouselColumnArray $columns;

    public AspectRatio $imageAspectRatio;

    public ImageSize $imageSize;
}
