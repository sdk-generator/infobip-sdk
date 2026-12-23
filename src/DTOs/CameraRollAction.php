<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ActionType3;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CameraRollAction extends DTO
{
    #[Required]
    public ActionType3 $type;

    #[Length(min: 0, max: 20)]
    public string $label;
}
