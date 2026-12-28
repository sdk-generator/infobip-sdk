<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\AppleMfb\Resource1\Messages\Post;

use \InfobipSDK\DTOs\AppleMfb\Resource1\Events\Post\RequestSchedulingSettings;
use \SDKRuntime\Models\DTO;

final class DefaultMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings $schedule;

    public UrlOptions $tracking;
}
