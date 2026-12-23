<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsTemplateInnerCardContentSuggestions;
use \SDKRuntime\Attributes\{Items, Length};
use \SDKRuntime\Models\DTO;

final class C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsTemplateInnerCardContent extends DTO
{
    #[Length(min: 1, max: 2000)]
    public string $description;

    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913CardMedia $media;

    #[Items(min: 0, max: 4)]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsTemplateInnerCardContentSuggestions $suggestions;

    #[Length(min: 1, max: 200)]
    public string $title;
}
