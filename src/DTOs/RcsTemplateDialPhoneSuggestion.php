<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsTemplateSuggestionType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class RcsTemplateDialPhoneSuggestion extends DTO
{
    #[Required]
    public RcsTemplateSuggestionType $type;

    #[Required, Pattern('^\\+?[0-9]\\d{1,14}$')]
    public string $phoneNumber;

    #[Required, Length(min: 1, max: 2048)]
    public string $postbackData;

    #[Required, Length(min: 1, max: 25)]
    public string $text;
}
