<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KakaoSangdamMessage;

use \InfobipSDK\Collections\FailoverDestinationPairArray;
use \InfobipSDK\DTOs\KakaoSangdamMessageValidityPeriod;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NonMsisdnSmsFailover extends DTO
{
    public FailoverDestinationPairArray $destinationMatching;

    public RegionalOptions $regional;

    public string $sender;

    #[Required]
    public string $text;

    public KakaoSangdamMessageValidityPeriod $validityPeriod;
}
