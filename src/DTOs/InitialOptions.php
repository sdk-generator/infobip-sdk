<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CameraFacingMode;
use \SDKRuntime\Models\DTO;

final class InitialOptions extends DTO
{
    public bool $audio;

    public CameraFacingMode $cameraFacingMode;

    public bool $muted;

    public bool $settings;

    public bool $video;
}
