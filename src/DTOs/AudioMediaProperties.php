<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class AudioMediaProperties extends DTO
{
    public bool $deaf;

    public bool $muted;

    public bool $userMuted;
}
