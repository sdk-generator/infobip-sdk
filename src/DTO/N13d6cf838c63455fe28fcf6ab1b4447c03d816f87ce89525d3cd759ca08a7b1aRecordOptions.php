<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aRecordOptions extends DTO
{
    public bool $beep;

    public string $escapeDigits;

    public string $identifier;

    #[Format('int32')]
    public int $maxSilence;
}
