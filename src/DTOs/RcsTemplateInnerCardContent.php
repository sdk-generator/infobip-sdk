<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsTemplateInnerCardContentSuggestions;
use \SDKRuntime\Attributes\{Items, Length};
use \SDKRuntime\Models\DTO;

final class RcsTemplateInnerCardContent extends DTO
{
    #[Length(min: 1, max: 2000)]
    public string $description;

    public CardMedia2 $media;

    #[Items(min: 0, max: 4)]
    public RcsTemplateInnerCardContentSuggestions $suggestions;

    #[Length(min: 1, max: 200)]
    public string $title;
}
