<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class DefaultMessageRequestOptions4 extends DTO
{
    public RequestSchedulingSettings13 $schedule;

    public UrlOptions $tracking;
}
