<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\AppleMfbEventRequest;

use \SDKRuntime\Models\DTO;

final class DefaultEventRequestOptions extends DTO
{
    public RequestSchedulingSettings $schedule;
}
