<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsTemplateSuggestionType;
use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class RcsTemplateCreateCalendarEventSuggestion extends DTO
{
    #[Required]
    public RcsTemplateSuggestionType $type;

    #[Length(min: 1, max: 500)]
    public string $description;

    #[Required, NullableField]
    public mixed $endTime;

    #[Required, Length(min: 1, max: 2048)]
    public string $postbackData;

    #[Required, NullableField]
    public mixed $startTime;

    #[Required, Length(min: 1, max: 25)]
    public string $text;

    #[Required, Length(min: 1, max: 100)]
    public string $title;
}
