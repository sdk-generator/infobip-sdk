<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\TikTokMessageOptions;

use \InfobipSDK\DTOs\KakaoSangdamMessageValidityPeriod;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DefaultSmsFailover extends DTO
{
    public RegionalOptions $regional;

    public string $sender;

    #[Required]
    public string $text;

    public KakaoSangdamMessageValidityPeriod $validityPeriod;
}
