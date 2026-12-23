<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NonMsisdnSmsFailover5DestinationMatching;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NonMsisdnSmsFailover5 extends DTO
{
    public NonMsisdnSmsFailover5DestinationMatching $destinationMatching;

    public RegionalOptions9 $regional;

    public string $sender;

    #[Required]
    public string $text;

    public ValidityPeriod2 $validityPeriod;
}
