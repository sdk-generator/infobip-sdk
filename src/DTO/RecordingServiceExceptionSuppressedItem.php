<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\RecordingServiceExceptionSuppressedItemStackTrace;
use \SDKRuntime\Models\DTO;

final class RecordingServiceExceptionSuppressedItem extends DTO
{
    public string $localizedMessage;

    public string $message;

    public RecordingServiceExceptionSuppressedItemStackTrace $stackTrace;
}
