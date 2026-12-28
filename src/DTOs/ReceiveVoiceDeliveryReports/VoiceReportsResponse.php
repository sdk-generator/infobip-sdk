<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveVoiceDeliveryReports;

use \InfobipSDK\Collections\ReceiveVoiceDeliveryReports\VoiceReportArray;
use \SDKRuntime\Models\DTO;

final class VoiceReportsResponse extends DTO
{
    public VoiceReportArray $results;
}
