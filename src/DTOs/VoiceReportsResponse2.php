<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\VoiceReportsResponse2Results;
use \SDKRuntime\Models\DTO;

final class VoiceReportsResponse2 extends DTO
{
    public VoiceReportsResponse2Results $results;
}
