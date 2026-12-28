<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\SuggestionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RequestLocationSuggestion extends DTO
{
    #[Required]
    public SuggestionType $type;

    #[Required, Length(min: 1, max: 2024)]
    public string $postbackData;

    #[Required, Length(min: 1, max: 25)]
    public string $text;
}
