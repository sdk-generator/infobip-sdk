<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Tts\Resource3\Reports\Get;

use \InfobipSDK\DTOs\Tts\Resource3\Reports\Get\VoiceReport;
use \TypedArray\TypedCollection;

final class VoiceReportArray extends TypedCollection
{
    protected VoiceReport $type;
}
