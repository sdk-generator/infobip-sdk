<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\RecordingServiceException;

use \InfobipSDK\Collections\RecordingServiceException\Cause\{StackTrace, Suppressed};
use \SDKRuntime\Models\DTO;

final class Cause extends DTO
{
    public string $localizedMessage;

    public string $message;

    public StackTrace $stackTrace;

    public Suppressed $suppressed;
}
