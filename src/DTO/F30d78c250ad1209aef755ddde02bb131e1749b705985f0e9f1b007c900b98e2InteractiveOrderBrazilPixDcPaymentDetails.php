<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2PixFlowType,
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageBrazilPixDcPa49ea025c4771b926
};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InteractiveOrderBrazilPixDcPaymentDetails extends DTO
{
    #[Required]
    public string $type;

    #[Length(min: 1)]
    public string $code;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2PixFlowType $flowType;

    #[Pattern('[A-Za-z0-9\\-_.]{1,35}')]
    public string $id;

    #[Length(min: 1)]
    public string $key;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageBrazilPixDcPa49ea025c4771b926 $keyType;

    #[Length(min: 1)]
    public string $merchantName;
}
