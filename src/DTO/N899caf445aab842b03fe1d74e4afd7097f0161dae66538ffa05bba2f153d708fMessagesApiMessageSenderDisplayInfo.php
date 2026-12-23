<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageSenderDisplayInfo extends DTO
{
    #[Pattern('')]
    public string $avatarUrl;

    #[Length(min: 0, max: 28)]
    public string $name;
}
