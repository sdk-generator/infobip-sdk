<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0NonMsisdnSmsFailoverDestinationMatching;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0NonMsisdnSmsFailover extends DTO
{
    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0NonMsisdnSmsFailoverDestinationMatching $destinationMatching;

    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0RegionalOptions $regional;

    public string $sender;

    #[Required]
    public string $text;

    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0ValidityPeriod $validityPeriod;
}
