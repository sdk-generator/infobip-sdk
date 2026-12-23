<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\RecordingNotFoundException;

use \InfobipSDK\Collections\{RecordingNotFoundExceptionCauseStackTrace, RecordingNotFoundExceptionCauseSuppressed};
use \SDKRuntime\Models\DTO;

final class Cause extends DTO
{
    public string $localizedMessage;

    public string $message;

    public RecordingNotFoundExceptionCauseStackTrace $stackTrace;

    public RecordingNotFoundExceptionCauseSuppressed $suppressed;
}
