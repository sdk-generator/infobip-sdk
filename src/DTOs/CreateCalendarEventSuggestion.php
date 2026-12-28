<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\SuggestionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateCalendarEventSuggestion extends DTO
{
    #[Required]
    public SuggestionType $type;

    #[Length(min: 1, max: 500)]
    public string $description;

    #[Required]
    public string $endTime;

    #[Required, Length(min: 1, max: 2024)]
    public string $postbackData;

    #[Required]
    public string $startTime;

    #[Required, Length(min: 1, max: 25)]
    public string $text;

    #[Required, Length(min: 1, max: 100)]
    public string $title;
}
