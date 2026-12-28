<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsTemplateSuggestionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsTemplateRequestLocationSuggestion extends DTO
{
    #[Required]
    public RcsTemplateSuggestionType $type;

    #[Required, Length(min: 1, max: 2048)]
    public string $postbackData;

    #[Required, Length(min: 1, max: 25)]
    public string $text;
}
