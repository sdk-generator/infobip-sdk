<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MediaStreamFinishedProperties extends DTO
{
    public string $configId;

    public string $reason;

    public string $streamId;
}
