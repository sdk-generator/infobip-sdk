<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{RecordingNotFoundExceptionStackTrace, RecordingNotFoundExceptionSuppressed};
use \SDKRuntime\Models\DTO;

final class RecordingNotFoundException extends DTO
{
    public RecordingNotFoundExceptionCause $cause;

    public string $localizedMessage;

    public string $message;

    public RecordingNotFoundExceptionStackTrace $stackTrace;

    public RecordingNotFoundExceptionSuppressed $suppressed;
}
