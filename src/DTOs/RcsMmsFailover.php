<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Rcs\Resource2\Messages\Post\MmsOutboundContent;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsMmsFailover extends DTO
{
    #[Required]
    public MmsOutboundContent $content;

    public string $sender;

    public KakaoSangdamValidityPeriod $validityPeriod;
}
