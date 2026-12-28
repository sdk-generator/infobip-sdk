<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ReceiveVoiceDeliveryReports;

use \InfobipSDK\DTOs\ReceiveVoiceDeliveryReports\VoiceReport;
use \TypedArray\TypedCollection;

final class VoiceReportArray extends TypedCollection
{
    protected VoiceReport $type;
}
