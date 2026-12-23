<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\VoiceReport;
use \TypedArray\TypedCollection;

final class VoiceReportResponseResults extends TypedCollection
{
    protected VoiceReport $type;
}
