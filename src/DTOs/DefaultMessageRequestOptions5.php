<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class DefaultMessageRequestOptions5 extends DTO
{
    public RequestSchedulingSettings18 $schedule;

    public UrlOptions $tracking;
}
