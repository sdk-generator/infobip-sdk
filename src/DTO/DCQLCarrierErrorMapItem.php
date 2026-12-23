<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class DCQLCarrierErrorMapItem extends DTO
{
    public string $code;

    public string $message;

    #[Format('int32')]
    public int $status;
}
