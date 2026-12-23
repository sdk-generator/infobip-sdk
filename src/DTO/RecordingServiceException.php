<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{RecordingServiceExceptionStackTrace, RecordingServiceExceptionSuppressed};
use \SDKRuntime\Models\DTO;

final class RecordingServiceException extends DTO
{
    public RecordingServiceExceptionCause $cause;

    public string $localizedMessage;

    public string $message;

    public RecordingServiceExceptionStackTrace $stackTrace;

    public RecordingServiceExceptionSuppressed $suppressed;
}
