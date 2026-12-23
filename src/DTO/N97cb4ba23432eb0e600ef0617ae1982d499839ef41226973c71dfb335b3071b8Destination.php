<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N97cb4ba23432eb0e600ef0617ae1982d499839ef41226973c71dfb335b3071b8Destination extends DTO
{
    public string $messageId;

    #[Required, Length(min: 1)]
    public string $to;
}
