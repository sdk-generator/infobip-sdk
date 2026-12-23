<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{CarouselRcsApiMtContentContents, CarouselRcsApiMtContentSuggestions};
use \InfobipSDK\Enums\{FreeFormRcsApiMtContentType, Height};
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class CarouselRcsApiMtContent extends DTO
{
    public FreeFormRcsApiMtContentType $type;

    public Height $cardWidth;

    #[Items(min: 2, max: 10)]
    public CarouselRcsApiMtContentContents $contents;

    #[Items(min: 0, max: 10)]
    public CarouselRcsApiMtContentSuggestions $suggestions;
}
