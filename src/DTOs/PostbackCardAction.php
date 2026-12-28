<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CardActionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostbackCardAction extends DTO
{
    public CardActionType $type;

    #[Required, Length(min: 1)]
    public string $postbackData;

    #[Required, Length(min: 1)]
    public string $title;
}
