<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class CallOptions extends DTO
{
    public bool $camera;

    public bool $chat;

    public bool $dialPad;

    public bool $mute;

    public bool $recordingIndicator;

    public bool $screenShare;

    public bool $settings;

    public bool $switchCameraFacingMode;
}
