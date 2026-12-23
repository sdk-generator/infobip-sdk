<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NonMsisdnSmsFailover2DestinationMatching;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NonMsisdnSmsFailover2 extends DTO
{
    public NonMsisdnSmsFailover2DestinationMatching $destinationMatching;

    public RegionalOptions2 $regional;

    public string $sender;

    #[Required]
    public string $text;

    public ValidityPeriod2 $validityPeriod;
}
