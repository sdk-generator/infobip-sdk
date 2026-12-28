<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TextRcsApiMtContent\Suggestions;
use \InfobipSDK\Enums\FreeFormRcsApiMtContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TextRcsApiMtContent extends DTO
{
    #[Required]
    public FreeFormRcsApiMtContentType $type;

    #[Length(min: 0, max: 10)]
    public Suggestions $suggestions;

    #[Required, Length(min: 1, max: 1000)]
    public string $text;
}
