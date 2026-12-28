<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\AppleMfbRequest;

use \InfobipSDK\DTOs\AppleMfbEventRequest\RequestSchedulingSettings;
use \SDKRuntime\Models\DTO;

final class DefaultMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings $schedule;

    public UrlOptions $tracking;
}
