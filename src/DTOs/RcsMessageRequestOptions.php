<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Rcs\Resource2\Messages\Post\RequestSchedulingSettings;
use \SDKRuntime\Models\DTO;

final class RcsMessageRequestOptions extends DTO
{
    public RcsMessageOrderingOptions $messageOrdering;

    public RequestSchedulingSettings $schedule;

    public UrlOptions $tracking;
}
