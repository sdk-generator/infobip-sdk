<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\{
    N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0UtilityPostbackParameter,
    N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0UtilityUrlParameter
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookOutboundUtilityMessageContentButtons extends TypedCollection
{
    #[Discriminator('type', ['POSTBACK' => N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0UtilityPostbackParameter::class, 'URL' => N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0UtilityUrlParameter::class])]
    protected N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0UtilityPostbackParameter|N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0UtilityUrlParameter $type;
}
