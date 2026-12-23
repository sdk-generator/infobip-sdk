<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75VerifyCodeRequest extends DTO
{
    #[Required, Pattern('\\d+')]
    public string $code;
}
