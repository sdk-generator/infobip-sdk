<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class DefaultMessageRequestOptions2 extends DTO
{
    public RequestSchedulingSettings8 $schedule;

    public UrlOptions $tracking;
}
