<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class StopRecording extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'stopRecording';

    #[Required]
    public CallbackUrl $callback;
}
