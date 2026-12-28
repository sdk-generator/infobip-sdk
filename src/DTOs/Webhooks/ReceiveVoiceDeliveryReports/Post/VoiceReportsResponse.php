<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveVoiceDeliveryReports\Post;

use \InfobipSDK\Collections\Webhooks\ReceiveVoiceDeliveryReports\Post\VoiceReportArray;
use \SDKRuntime\Models\DTO;

final class VoiceReportsResponse extends DTO
{
    public VoiceReportArray $results;
}
