<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Tts\Resource3\Reports\Get\VoiceReportArray;
use \SDKRuntime\Models\DTO;

final class VoiceReportResponse extends DTO
{
    public VoiceReportArray $results;
}
