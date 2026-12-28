<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\DeprecatedReceiveVoiceDeliveryReports;

use \InfobipSDK\DTOs\DeprecatedReceiveVoiceDeliveryReports\VoiceReport;
use \TypedArray\TypedCollection;

final class VoiceReportArray extends TypedCollection
{
    protected VoiceReport $type;
}
