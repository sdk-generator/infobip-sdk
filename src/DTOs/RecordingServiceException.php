<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{RecordingServiceExceptionStackTrace, RecordingServiceExceptionSuppressed};
use \InfobipSDK\DTOs\RecordingServiceException\Cause;
use \SDKRuntime\Models\DTO;

final class RecordingServiceException extends DTO
{
    public Cause $cause;

    public string $localizedMessage;

    public string $message;

    public RecordingServiceExceptionStackTrace $stackTrace;

    public RecordingServiceExceptionSuppressed $suppressed;
}
