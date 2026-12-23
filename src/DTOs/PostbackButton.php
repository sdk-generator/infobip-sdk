<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ButtonType3;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostbackButton extends DTO
{
    public ButtonType3 $type;

    #[Length(min: 1)]
    public string $payload;

    #[Length(min: 1)]
    public string $title;
}
