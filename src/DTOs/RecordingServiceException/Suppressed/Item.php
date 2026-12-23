<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\RecordingServiceException\Suppressed;

use \InfobipSDK\Collections\RecordingServiceExceptionSuppressedItemStackTrace;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $localizedMessage;

    public string $message;

    public RecordingServiceExceptionSuppressedItemStackTrace $stackTrace;
}
