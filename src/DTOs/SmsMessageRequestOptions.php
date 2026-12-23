<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SmsMessageRequestOptions extends DTO
{
    public Tracking $conversionTracking;

    public bool $includeSmsCountInResponse;

    public RequestSchedulingSettings3 $schedule;

    public UrlOptions $tracking;
}
