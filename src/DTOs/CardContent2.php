<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CardContent2Suggestions;
use \SDKRuntime\Attributes\{Items, Length};
use \SDKRuntime\Models\DTO;

final class CardContent2 extends DTO
{
    #[Length(min: 1, max: 2000)]
    public string $description;

    public CardMedia $media;

    #[Items(min: 0, max: 4)]
    public CardContent2Suggestions $suggestions;

    #[Length(min: 1, max: 200)]
    public string $title;
}
