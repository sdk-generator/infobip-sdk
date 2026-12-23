<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\RecordingServiceExceptionCauseSuppressedItemStackTrace;
use \SDKRuntime\Models\DTO;

final class RecordingServiceExceptionCauseSuppressedItem extends DTO
{
    public string $localizedMessage;

    public string $message;

    public RecordingServiceExceptionCauseSuppressedItemStackTrace $stackTrace;
}
