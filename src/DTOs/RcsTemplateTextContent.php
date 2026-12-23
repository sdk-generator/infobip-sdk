<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsTemplateTextContentSuggestions;
use \InfobipSDK\Enums\RcsTemplateContentType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsTemplateTextContent extends DTO
{
    #[Required]
    public RcsTemplateContentType $type;

    #[Items(min: 0, max: 11)]
    public RcsTemplateTextContentSuggestions $suggestions;

    #[Length(min: 0, max: 2500)]
    public string $text;
}
