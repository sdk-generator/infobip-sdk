<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class CallAPI extends DTO
{
    #[Format('int32')]
    public int $actionId;

    #[Required]
    public CallApiOptions $options;

    #[Required]
    public string $request;
}
