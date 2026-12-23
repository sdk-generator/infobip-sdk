<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\RecordingNotFoundExceptionCauseSuppressedItemStackTrace;
use \SDKRuntime\Models\DTO;

final class RecordingNotFoundExceptionCauseSuppressedItem extends DTO
{
    public string $localizedMessage;

    public string $message;

    public RecordingNotFoundExceptionCauseSuppressedItemStackTrace $stackTrace;
}
