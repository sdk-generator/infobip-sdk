<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TranscriptionResultArray;
use \SDKRuntime\Models\DTO;

final class TranscriptionProperties extends DTO
{
    public TranscriptionResultArray $results;
}
