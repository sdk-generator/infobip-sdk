<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\RcsMessageRequestOptions\RequestSchedulingSettings;
use \SDKRuntime\Models\DTO;

final class RcsMessageRequestOptions extends DTO
{
    public RcsMessageOrderingOptions $messageOrdering;

    public RequestSchedulingSettings $schedule;

    public UrlOptions $tracking;
}
