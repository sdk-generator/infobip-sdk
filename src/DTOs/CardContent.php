<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CardContentCardActions;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class CardContent extends DTO
{
    #[Items(min: 0, max: 4)]
    public CardContentCardActions $cardActions;

    #[Required, Length(min: 1, max: 2000)]
    public string $description;

    public string $imageUrl;

    #[Length(min: 1, max: 200)]
    public string $title;
}
