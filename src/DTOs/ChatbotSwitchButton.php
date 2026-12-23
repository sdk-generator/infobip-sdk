<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ButtonType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ChatbotSwitchButton extends DTO
{
    public ButtonType $type;

    #[Length(min: 0, max: 50)]
    public string $chatEvent;

    #[Length(min: 0, max: 50)]
    public string $chatExtra;

    #[Length(min: 0, max: 28)]
    public string $name;
}
