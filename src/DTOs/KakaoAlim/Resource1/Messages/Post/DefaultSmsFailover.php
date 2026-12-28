<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KakaoAlim\Resource1\Messages\Post;

use \InfobipSDK\DTOs\KakaoSangdamValidityPeriod;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DefaultSmsFailover extends DTO
{
    public RegionalOptions $regional;

    public string $sender;

    #[Required]
    public string $text;

    public KakaoSangdamValidityPeriod $validityPeriod;
}
