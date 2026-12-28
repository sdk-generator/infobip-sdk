<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\LineOa\Resource1\Logs\Get;

use \InfobipSDK\Enums\LineOa\Resource1\Logs\Get\ActionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostbackAction extends DTO
{
    #[Required]
    public ActionType $type;

    #[Required, Length(min: 0, max: 300)]
    public string $data;

    #[Length(min: 0, max: 300)]
    public string $displayText;

    #[Required, Length(min: 0, max: 20)]
    public string $label;
}
