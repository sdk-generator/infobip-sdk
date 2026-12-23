<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NonMsisdnSmsFailover3DestinationMatching;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NonMsisdnSmsFailover3 extends DTO
{
    public NonMsisdnSmsFailover3DestinationMatching $destinationMatching;

    public RegionalOptions7 $regional;

    public string $sender;

    #[Required]
    public string $text;

    public ValidityPeriod2 $validityPeriod;
}
