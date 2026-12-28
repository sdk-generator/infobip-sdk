<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsTemplateSuggestionType;
use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class RcsTemplateShowLocationSuggestion extends DTO
{
    #[Required]
    public RcsTemplateSuggestionType $type;

    #[Length(min: 1, max: 100)]
    public string $label;

    #[Required, Range(min: -90, max: 90)]
    public float|string $latitude;

    #[Required, Range(min: -180, max: 180)]
    public float|string $longitude;

    #[Required, Length(min: 1, max: 2048)]
    public string $postbackData;

    #[Required, Length(min: 1, max: 25)]
    public string $text;
}
