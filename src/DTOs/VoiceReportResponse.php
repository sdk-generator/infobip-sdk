<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\VoiceReportResponseResults;
use \SDKRuntime\Models\DTO;

final class VoiceReportResponse extends DTO
{
    public VoiceReportResponseResults $results;
}
