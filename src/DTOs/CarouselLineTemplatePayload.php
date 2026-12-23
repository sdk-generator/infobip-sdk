<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CarouselLineTemplatePayloadColumns;
use \InfobipSDK\Enums\{AspectRatio, ImageSize, LineTemplatePayloadType};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class CarouselLineTemplatePayload extends DTO
{
    #[Required]
    public LineTemplatePayloadType $type;

    #[Items(min: 1, max: 10)]
    public CarouselLineTemplatePayloadColumns $columns;

    public AspectRatio $imageAspectRatio;

    public ImageSize $imageSize;
}
