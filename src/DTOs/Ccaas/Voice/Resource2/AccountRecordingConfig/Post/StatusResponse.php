<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Ccaas\Voice\Resource2\AccountRecordingConfig\Post;

use \InfobipSDK\Enums\Ccaas\Voice\Resource2\AccountRecordingConfig\Post\Status;
use \SDKRuntime\Models\DTO;

final class StatusResponse extends DTO
{
    public Status $Status;

    public string $message;
}
