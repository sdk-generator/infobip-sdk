<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{RecordingServiceExceptionCauseStackTrace, RecordingServiceExceptionCauseSuppressed};
use \SDKRuntime\Models\DTO;

final class RecordingServiceExceptionCause extends DTO
{
    public string $localizedMessage;

    public string $message;

    public RecordingServiceExceptionCauseStackTrace $stackTrace;

    public RecordingServiceExceptionCauseSuppressed $suppressed;
}
