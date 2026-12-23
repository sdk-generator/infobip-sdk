<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ImageCarouselLineTemplatePayloadColumns;
use \InfobipSDK\Enums\LineTemplatePayloadType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ImageCarouselLineTemplatePayload extends DTO
{
    #[Required]
    public LineTemplatePayloadType $type;

    #[Items(min: 1, max: 10)]
    public ImageCarouselLineTemplatePayloadColumns $columns;
}
