<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class NumberMaskingRecording extends DTO
{
    public bool $enabled;

    public bool $recordCalleeAnnouncement;
}
