<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsTemplateTextContent\Suggestions;
use \InfobipSDK\Enums\RcsTemplateContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsTemplateTextContent extends DTO
{
    #[Required]
    public RcsTemplateContentType $type;

    #[Length(min: 0, max: 11)]
    public Suggestions $suggestions;

    #[Required, Length(min: 0, max: 2500)]
    public string $text;
}
