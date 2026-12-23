<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TerminationReason;
use \SDKRuntime\Models\DTO;

final class SpeechCaptureProperties extends DTO
{
    public float $confidence;

    public string $fullText;

    public string $matchedKeyPhrase;

    public TerminationReason $terminationReason;
}
