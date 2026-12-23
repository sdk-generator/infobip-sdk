<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class DefaultMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings6 $schedule;

    public UrlOptions $tracking;
}
