<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\RecordingServiceException;

use \InfobipSDK\Collections\{RecordingServiceExceptionCauseStackTrace, RecordingServiceExceptionCauseSuppressed};
use \SDKRuntime\Models\DTO;

final class Cause extends DTO
{
    public string $localizedMessage;

    public string $message;

    public RecordingServiceExceptionCauseStackTrace $stackTrace;

    public RecordingServiceExceptionCauseSuppressed $suppressed;
}
