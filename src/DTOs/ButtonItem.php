<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Zalo\Resource1\Sender\BySender\Templates\Get\ButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ButtonItem extends DTO
{
    #[Required, Length(min: 1, max: 200)]
    public string $content;

    #[Required, Length(min: 5, max: 30)]
    public string $title;

    #[Required]
    public ButtonType $type;
}
