<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DefaultSmsFailover6 extends DTO
{
    public RegionalOptions16 $regional;

    public string $sender;

    #[Required]
    public string $text;

    public ValidityPeriod2 $validityPeriod;
}
