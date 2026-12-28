<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\DeprecatedReceiveVoiceDeliveryReports;

use \InfobipSDK\Collections\DeprecatedReceiveVoiceDeliveryReports\VoiceReportArray;
use \SDKRuntime\Models\DTO;

final class VoiceReportsResponse extends DTO
{
    public VoiceReportArray $results;
}
