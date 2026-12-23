<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62OpenUrlApplicationType,
    B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62SuggestionType,
    B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62WebviewViewModeType
};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62OpenUrlSuggestion extends DTO
{
    #[Required]
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62SuggestionType $type;

    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62OpenUrlApplicationType $application;

    #[Length(min: 1, max: 2024)]
    public string $postbackData;

    #[Length(min: 1, max: 25)]
    public string $text;

    #[Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1, max: 2048)]
    public string $url;

    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62WebviewViewModeType $webviewViewMode;
}
