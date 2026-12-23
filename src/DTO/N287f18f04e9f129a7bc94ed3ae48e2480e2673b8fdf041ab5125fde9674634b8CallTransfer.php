<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallTransfer extends DTO
{
    #[Format('int32')]
    public int $callTransferMaxDuration;

    public string $equals;

    #[Required]
    public string $if;

    #[Required]
    public string $transferTo;
}
