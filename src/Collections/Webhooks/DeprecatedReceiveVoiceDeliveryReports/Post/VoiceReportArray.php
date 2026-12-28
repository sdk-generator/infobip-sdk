<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\DeprecatedReceiveVoiceDeliveryReports\Post;

use \InfobipSDK\DTOs\Webhooks\DeprecatedReceiveVoiceDeliveryReports\Post\VoiceReport;
use \TypedArray\TypedCollection;

final class VoiceReportArray extends TypedCollection
{
    protected VoiceReport $type;
}
