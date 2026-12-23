<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NonMsisdnSmsFailover6DestinationMatching;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NonMsisdnSmsFailover6 extends DTO
{
    public NonMsisdnSmsFailover6DestinationMatching $destinationMatching;

    public RegionalOptions12 $regional;

    public string $sender;

    #[Required]
    public string $text;

    public ValidityPeriod2 $validityPeriod;
}
