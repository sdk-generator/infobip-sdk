<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62SuggestionType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsTemplateDialPhoneSuggestion extends DTO
{
    #[Required]
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62SuggestionType $type;

    #[Pattern('^\\+?[0-9]\\d{1,14}$')]
    public string $phoneNumber;

    #[Length(min: 1, max: 2048)]
    public string $postbackData;

    #[Length(min: 1, max: 25)]
    public string $text;
}
