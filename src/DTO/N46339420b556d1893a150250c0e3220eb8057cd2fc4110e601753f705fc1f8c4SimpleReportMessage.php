<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageHeaderType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class N46339420b556d1893a150250c0e3220eb8057cd2fc4110e601753f705fc1f8c4SimpleReportMessage extends DTO
{
    #[RequestOnly]
    public string $text;

    #[RequestOnly]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageHeaderType $type;
}
