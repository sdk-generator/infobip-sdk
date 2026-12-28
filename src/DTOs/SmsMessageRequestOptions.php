<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\SmsMessageRequestOptions\{RequestSchedulingSettings, Tracking};
use \SDKRuntime\Models\DTO;

final class SmsMessageRequestOptions extends DTO
{
    public Tracking $conversionTracking;

    public bool $includeSmsCountInResponse;

    public RequestSchedulingSettings $schedule;

    public UrlOptions $tracking;
}
