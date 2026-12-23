<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\TranscriptionPropertiesResults;
use \SDKRuntime\Models\DTO;

final class TranscriptionProperties extends DTO
{
    public TranscriptionPropertiesResults $results;
}
