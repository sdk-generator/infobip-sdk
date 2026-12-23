<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RepeatWhileRepeat;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RepeatWhile extends DTO
{
    #[Required]
    public RepeatWhileRepeat $repeat;

    #[Required]
    public string $while;
}
