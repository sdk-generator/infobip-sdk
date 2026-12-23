<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class NumberMaskingRecording extends DTO
{
    public bool $enabled;

    public bool $recordCalleeAnnouncement;
}
