<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ButtonType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class MessageDeliveryButton extends DTO
{
    public ButtonType $type;

    #[Length(min: 0, max: 28)]
    public string $name;
}
