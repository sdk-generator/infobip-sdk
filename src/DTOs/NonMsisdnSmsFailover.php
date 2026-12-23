<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NonMsisdnSmsFailoverDestinationMatching;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NonMsisdnSmsFailover extends DTO
{
    public NonMsisdnSmsFailoverDestinationMatching $destinationMatching;

    public RegionalOptions $regional;

    public string $sender;

    #[Required]
    public string $text;

    public ValidityPeriod $validityPeriod;
}
