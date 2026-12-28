<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class CallTransfer extends DTO
{
    #[Format('int32')]
    public int $callTransferMaxDuration;

    public string $equals;

    #[Required]
    public string $if;

    #[Required]
    public string $transferTo;
}
