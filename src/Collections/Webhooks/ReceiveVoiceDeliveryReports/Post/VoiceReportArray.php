<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\ReceiveVoiceDeliveryReports\Post;

use \InfobipSDK\DTOs\Webhooks\ReceiveVoiceDeliveryReports\Post\VoiceReport;
use \TypedArray\TypedCollection;

final class VoiceReportArray extends TypedCollection
{
    protected VoiceReport $type;
}
