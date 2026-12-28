<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Messenger\Resource1\Logs\Get\ButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CallButton extends DTO
{
    public ButtonType $type;

    #[Required, Length(min: 1)]
    public string $payload;

    #[Required, Length(min: 0, max: 20)]
    public string $title;
}
