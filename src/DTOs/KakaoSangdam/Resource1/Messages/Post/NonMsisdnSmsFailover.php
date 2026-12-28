<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KakaoSangdam\Resource1\Messages\Post;

use \InfobipSDK\Collections\FailoverDestinationPairArray;
use \InfobipSDK\DTOs\KakaoSangdamValidityPeriod;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NonMsisdnSmsFailover extends DTO
{
    public FailoverDestinationPairArray $destinationMatching;

    public RegionalOptions $regional;

    public string $sender;

    #[Required]
    public string $text;

    public KakaoSangdamValidityPeriod $validityPeriod;
}
