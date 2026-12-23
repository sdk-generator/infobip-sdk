<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TextRcsApiMtContentSuggestions;
use \InfobipSDK\Enums\FreeFormRcsApiMtContentType;
use \SDKRuntime\Attributes\{Items, Length};
use \SDKRuntime\Models\DTO;

final class TextRcsApiMtContent extends DTO
{
    public FreeFormRcsApiMtContentType $type;

    #[Items(min: 0, max: 10)]
    public TextRcsApiMtContentSuggestions $suggestions;

    #[Length(min: 1, max: 1000)]
    public string $text;
}
