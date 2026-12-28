<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\RcsMmsFailover\MmsOutboundContent;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsMmsFailover extends DTO
{
    #[Required]
    public MmsOutboundContent $content;

    public string $sender;

    public KakaoSangdamMessageValidityPeriod $validityPeriod;
}
