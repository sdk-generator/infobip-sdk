<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsMessageRequestOptions extends DTO
{
    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Tracking $conversionTracking;

    public bool $includeSmsCountInResponse;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630RequestSchedulingSettings $schedule;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630UrlOptions $tracking;
}
