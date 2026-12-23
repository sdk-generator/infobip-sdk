<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class DefaultMessageRequestOptions3 extends DTO
{
    public RequestSchedulingSettings12 $schedule;

    public UrlOptions3 $tracking;
}
