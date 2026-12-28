<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\VoiceReportResponse;

use \InfobipSDK\DTOs\VoiceReportResponse\VoiceReport;
use \TypedArray\TypedCollection;

final class VoiceReportArray extends TypedCollection
{
    protected VoiceReport $type;
}
