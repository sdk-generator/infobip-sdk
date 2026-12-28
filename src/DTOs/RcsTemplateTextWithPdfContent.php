<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsTemplateTextWithPdfContent\Suggestions;
use \InfobipSDK\Enums\{MessageOrder, RcsTemplateContentType};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class RcsTemplateTextWithPdfContent extends DTO
{
    #[Required]
    public RcsTemplateContentType $type;

    #[Required]
    public MessageOrder $messageOrder;

    #[Length(min: 0, max: 11)]
    public Suggestions $suggestions;

    #[Required, Length(min: 0, max: 1000)]
    public string $text;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1, max: 1000)]
    public string $url;
}
