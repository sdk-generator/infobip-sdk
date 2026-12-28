<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\RecordingNotFoundException;

use \InfobipSDK\Collections\RecordingNotFoundException\Cause\{StackTrace, Suppressed};
use \SDKRuntime\Models\DTO;

final class Cause extends DTO
{
    public string $localizedMessage;

    public string $message;

    public StackTrace $stackTrace;

    public Suppressed $suppressed;
}
