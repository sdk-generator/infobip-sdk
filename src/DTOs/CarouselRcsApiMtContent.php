<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CarouselRcsApiMtContent\Suggestions;
use \InfobipSDK\Collections\Ott\Rcs\Resource1\Message\Post\CardContentArray;
use \InfobipSDK\Enums\{FreeFormRcsApiMtContentType, Width};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CarouselRcsApiMtContent extends DTO
{
    #[Required]
    public FreeFormRcsApiMtContentType $type;

    #[Required]
    public Width $cardWidth;

    #[Required, Length(min: 2, max: 10)]
    public CardContentArray $contents;

    #[Length(min: 0, max: 10)]
    public Suggestions $suggestions;
}
