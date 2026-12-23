<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\ActivityType;
use \SDKRuntime\Models\DTO;

final class UserActivityResponse extends DTO
{
    public ActivityType $activityType;

    public string $sessionId;

    public string $timestamp;
}
