<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CardContentSuggestions;
use \SDKRuntime\Attributes\{Items, Length};
use \SDKRuntime\Models\DTO;

final class B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CardContent extends DTO
{
    #[Length(min: 1, max: 2000)]
    public string $description;

    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CardMedia $media;

    #[Items(min: 0, max: 4)]
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CardContentSuggestions $suggestions;

    #[Length(min: 1, max: 200)]
    public string $title;
}
