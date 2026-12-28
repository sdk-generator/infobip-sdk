<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LineOa\Resource1\Logs\Get\ActionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CameraRollAction extends DTO
{
    #[Required]
    public ActionType $type;

    #[Required, Length(min: 0, max: 20)]
    public string $label;
}
