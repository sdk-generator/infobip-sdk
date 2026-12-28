<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ViberBotMessage;

use \InfobipSDK\Collections\FailoverDestinationPairArray;
use \InfobipSDK\DTOs\ViberBotMessageValidityPeriod;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NonMsisdnSmsFailover extends DTO
{
    public FailoverDestinationPairArray $destinationMatching;

    public RegionalOptions $regional;

    public string $sender;

    #[Required]
    public string $text;

    public ViberBotMessageValidityPeriod $validityPeriod;
}
