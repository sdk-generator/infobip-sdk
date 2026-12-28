<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class Hangup extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'hangup';

    public string $errorCode;
}
