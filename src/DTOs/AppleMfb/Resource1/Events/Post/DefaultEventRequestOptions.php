<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\AppleMfb\Resource1\Events\Post;

use \SDKRuntime\Models\DTO;

final class DefaultEventRequestOptions extends DTO
{
    public RequestSchedulingSettings $schedule;
}
