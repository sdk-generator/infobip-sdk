<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ImageCarouselColumnArray;
use \InfobipSDK\Enums\LineTemplatePayloadType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ImageCarouselLineTemplatePayload extends DTO
{
    #[Required]
    public LineTemplatePayloadType $type;

    #[Required, Length(min: 1, max: 10)]
    public ImageCarouselColumnArray $columns;
}
