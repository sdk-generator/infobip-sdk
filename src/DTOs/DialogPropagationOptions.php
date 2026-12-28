<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Calls\Resource1\Dialogs\Post\RingbackGeneration;
use \SDKRuntime\Models\DTO;

final class DialogPropagationOptions extends DTO
{
    public bool $childCallHangup;

    public bool $childCallRinging;

    public RingbackGeneration $ringbackGeneration;
}
