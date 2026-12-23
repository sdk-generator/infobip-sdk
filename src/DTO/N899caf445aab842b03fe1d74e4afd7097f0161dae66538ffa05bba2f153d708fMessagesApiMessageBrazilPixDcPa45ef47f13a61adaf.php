<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageBrazilPixDcPa49ea025c4771b926,
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessagePaymentConfigurationType
};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageBrazilPixDcPa45ef47f13a61adaf extends DTO
{
    #[Required]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessagePaymentConfigurationType $type;

    public string $code;

    public string $id;

    public string $key;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageBrazilPixDcPa49ea025c4771b926 $keyType;

    public string $merchantName;

    #[Length(min: 1, max: 60)]
    public string $name;
}
