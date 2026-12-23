<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62SuggestionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CreateCalendarEventSuggestion extends DTO
{
    #[Required]
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62SuggestionType $type;

    #[Length(min: 1, max: 500)]
    public string $description;

    public string $endTime;

    #[Length(min: 1, max: 2024)]
    public string $postbackData;

    public string $startTime;

    #[Length(min: 1, max: 25)]
    public string $text;

    #[Length(min: 1, max: 100)]
    public string $title;
}
