<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\RecordingServiceException\Cause\Suppressed;

use \InfobipSDK\Collections\RecordingServiceExceptionCauseSuppressedItemStackTrace;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $localizedMessage;

    public string $message;

    public RecordingServiceExceptionCauseSuppressedItemStackTrace $stackTrace;
}
