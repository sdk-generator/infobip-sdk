<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ResultType;
use \SDKRuntime\Models\DTO;

final class TranscriptionResult extends DTO
{
    public float $confidence;

    public string $endTime;

    public string $startTime;

    public string $text;

    public ResultType $type;
}
