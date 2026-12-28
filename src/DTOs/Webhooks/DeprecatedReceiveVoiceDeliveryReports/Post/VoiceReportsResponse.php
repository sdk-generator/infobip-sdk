<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\DeprecatedReceiveVoiceDeliveryReports\Post;

use \InfobipSDK\Collections\Webhooks\DeprecatedReceiveVoiceDeliveryReports\Post\VoiceReportArray;
use \SDKRuntime\Models\DTO;

final class VoiceReportsResponse extends DTO
{
    public VoiceReportArray $results;
}
