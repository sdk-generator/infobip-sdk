<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsTemplateTextWithPdfContentSuggestions;
use \InfobipSDK\Enums\{MessageOrder, RcsTemplateContentType};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class RcsTemplateTextWithPdfContent extends DTO
{
    #[Required]
    public RcsTemplateContentType $type;

    public MessageOrder $messageOrder;

    #[Items(min: 0, max: 11)]
    public RcsTemplateTextWithPdfContentSuggestions $suggestions;

    #[Length(min: 0, max: 1000)]
    public string $text;

    #[Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1, max: 1000)]
    public string $url;
}
