<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageFlowActionType, Type16
};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaFlowButtonApiData extends DTO
{
    public Type16 $type;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageFlowActionType $flowAction;

    public int $flowId;

    public string $navigateScreen;

    #[Length(min: 0, max: 25)]
    public string $text;
}
