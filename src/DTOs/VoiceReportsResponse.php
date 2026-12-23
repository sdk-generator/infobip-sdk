<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\VoiceReportsResponseResults;
use \SDKRuntime\Models\DTO;

final class VoiceReportsResponse extends DTO
{
    public VoiceReportsResponseResults $results;
}
