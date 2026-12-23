<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordingPlayContent extends DTO
{
    #[Required, Length(min: 1)]
    public string $fileId;

    #[Wire('type')]
    public const string TYPE = 'RECORDING';
}
