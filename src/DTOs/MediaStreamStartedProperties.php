<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MediaStreamStartedProperties extends DTO
{
    public string $configId;

    public string $streamId;
}
