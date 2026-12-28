<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\LineOa\Resource1\Logs\Get;

use \InfobipSDK\Enums\LineOa\Resource1\Logs\Get\ActionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessageAction extends DTO
{
    #[Required]
    public ActionType $type;

    #[Required, Length(min: 0, max: 20)]
    public string $label;

    #[Required, Length(min: 0, max: 300)]
    public string $text;
}
