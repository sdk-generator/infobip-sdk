<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CardActionType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostbackCardAction extends DTO
{
    public CardActionType $type;

    #[Length(min: 1)]
    public string $postbackData;

    #[Length(min: 1)]
    public string $title;
}
