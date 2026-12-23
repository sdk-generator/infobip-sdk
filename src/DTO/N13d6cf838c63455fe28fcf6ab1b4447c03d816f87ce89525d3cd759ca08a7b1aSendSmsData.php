<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aSendSmsData extends DTO
{
    #[Required]
    public string $from;

    #[Required]
    public string $text;

    #[Required]
    public string $to;
}
