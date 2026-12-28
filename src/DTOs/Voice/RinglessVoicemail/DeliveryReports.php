<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Voice\RinglessVoicemail;

use \InfobipSDK\Collections\Voice\RinglessVoicemail\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
