<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RepeatWhile\Repeat;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RepeatWhile extends DTO
{
    #[Required]
    public Repeat $repeat;

    #[Required]
    public string $while;
}
