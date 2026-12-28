<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{OpenUrlApplicationType, RcsTemplateSuggestionType, WebviewViewModeType};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class RcsTemplateOpenUrlSuggestion extends DTO
{
    #[Required]
    public RcsTemplateSuggestionType $type;

    public OpenUrlApplicationType $application;

    #[Required, Length(min: 1, max: 2048)]
    public string $postbackData;

    #[Required, Length(min: 1, max: 25)]
    public string $text;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1, max: 2048)]
    public string $url;

    public WebviewViewModeType $webviewViewMode;
}
