<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsTemplateInnerCardContent\Suggestions;
use \InfobipSDK\DTOs\Rcs\Resource1\Senders\BySender\Templates\Post\CardMedia;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class RcsTemplateInnerCardContent extends DTO
{
    #[Length(min: 1, max: 2000)]
    public string $description;

    public CardMedia $media;

    #[Length(min: 0, max: 4)]
    public Suggestions $suggestions;

    #[Length(min: 1, max: 200)]
    public string $title;
}
