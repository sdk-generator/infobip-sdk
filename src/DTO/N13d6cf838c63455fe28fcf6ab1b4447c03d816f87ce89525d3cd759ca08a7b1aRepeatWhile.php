<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aRepeatWhileRepeat;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aRepeatWhile extends DTO
{
    #[Required]
    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aRepeatWhileRepeat $repeat;

    #[Required]
    public string $while;
}
