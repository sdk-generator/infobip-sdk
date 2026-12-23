<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14TimeOfDay extends DTO
{
    #[Format('int32'), Range(min: 0, max: 23)]
    public int $hour;

    #[Format('int32'), Range(min: 0, max: 59)]
    public int $minute;
}
