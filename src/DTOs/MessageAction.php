<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ActionType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class MessageAction extends DTO
{
    public ActionType $type;

    #[Length(min: 0, max: 20)]
    public string $label;

    #[Length(min: 0, max: 300)]
    public string $text;
}
