<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class RcsMessageRequestOptions extends DTO
{
    public RcsMessageOrderingOptions $messageOrdering;

    public RequestSchedulingSettings14 $schedule;

    public UrlOptions $tracking;
}
