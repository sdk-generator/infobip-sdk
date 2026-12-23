<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookOutboundContentType,
    N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0SenderAction
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookOutboundSenderActionContent extends DTO
{
    #[Required]
    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookOutboundContentType $type;

    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0SenderAction $senderAction;
}
