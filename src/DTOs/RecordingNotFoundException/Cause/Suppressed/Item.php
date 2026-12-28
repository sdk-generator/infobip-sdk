<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\RecordingNotFoundException\Cause\Suppressed;

use \InfobipSDK\Collections\RecordingNotFoundException\Cause\Suppressed\Item\StackTrace;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $localizedMessage;

    public string $message;

    public StackTrace $stackTrace;
}
