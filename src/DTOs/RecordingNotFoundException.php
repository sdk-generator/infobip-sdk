<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{RecordingNotFoundExceptionStackTrace, RecordingNotFoundExceptionSuppressed};
use \InfobipSDK\DTOs\RecordingNotFoundException\Cause;
use \SDKRuntime\Models\DTO;

final class RecordingNotFoundException extends DTO
{
    public Cause $cause;

    public string $localizedMessage;

    public string $message;

    public RecordingNotFoundExceptionStackTrace $stackTrace;

    public RecordingNotFoundExceptionSuppressed $suppressed;
}
