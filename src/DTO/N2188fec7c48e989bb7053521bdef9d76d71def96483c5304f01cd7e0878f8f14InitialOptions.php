<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14CameraFacingMode;
use \SDKRuntime\Models\DTO;

final class N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14InitialOptions extends DTO
{
    public bool $audio;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14CameraFacingMode $cameraFacingMode;

    public bool $muted;

    public bool $settings;

    public bool $video;
}
