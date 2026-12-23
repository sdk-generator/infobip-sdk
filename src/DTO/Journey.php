<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Journey extends DTO
{
    #[Required]
    public int $journeyId;

    public int $journeyVersion;
}
