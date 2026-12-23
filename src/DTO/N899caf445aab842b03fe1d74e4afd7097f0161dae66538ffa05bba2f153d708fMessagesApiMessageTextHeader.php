<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Wire};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageTextHeader extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'TEXT';

    #[Length(min: 1)]
    public string $text;
}
