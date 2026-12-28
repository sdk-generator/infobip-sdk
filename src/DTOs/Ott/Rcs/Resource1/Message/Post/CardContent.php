<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Ott\Rcs\Resource1\Message\Post;

use \InfobipSDK\Collections\Ott\Rcs\Resource1\Message\Post\CardContent\Suggestions;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class CardContent extends DTO
{
    #[Length(min: 1, max: 2000)]
    public string $description;

    public CardMedia $media;

    #[Length(min: 0, max: 4)]
    public Suggestions $suggestions;

    #[Length(min: 1, max: 200)]
    public string $title;
}
