<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MmsUnificationSmsFailover extends DTO
{
    public MmsUnificationFailoverRegionalOptions $regional;

    public string $sender;

    #[Required]
    public string $text;

    public KakaoSangdamMessageValidityPeriod $validityPeriod;
}
