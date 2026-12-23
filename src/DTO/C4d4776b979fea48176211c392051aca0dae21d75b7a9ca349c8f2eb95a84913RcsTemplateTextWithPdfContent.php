<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsTemplateTextWithPdfContentSuggestions;
use \InfobipSDK\Enums\{
    C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913MessageOrder,
    C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsTemplateContentType
};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsTemplateTextWithPdfContent extends DTO
{
    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsTemplateContentType $type;

    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913MessageOrder $messageOrder;

    #[Items(min: 0, max: 11)]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsTemplateTextWithPdfContentSuggestions $suggestions;

    #[Length(min: 0, max: 1000)]
    public string $text;

    #[Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1, max: 1000)]
    public string $url;
}
