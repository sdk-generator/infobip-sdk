<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsMmsFailover extends DTO
{
    #[Required]
    public MmsOutboundContent $content;

    public string $sender;

    public ValidityPeriod2 $validityPeriod;
}
