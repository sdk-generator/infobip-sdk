<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{RecordingNotFoundExceptionCauseStackTrace, RecordingNotFoundExceptionCauseSuppressed};
use \SDKRuntime\Models\DTO;

final class RecordingNotFoundExceptionCause extends DTO
{
    public string $localizedMessage;

    public string $message;

    public RecordingNotFoundExceptionCauseStackTrace $stackTrace;

    public RecordingNotFoundExceptionCauseSuppressed $suppressed;
}
