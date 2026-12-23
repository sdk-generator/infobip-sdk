<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8StopRecording extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'stopRecording';

    #[Required]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallbackUrl $callback;
}
