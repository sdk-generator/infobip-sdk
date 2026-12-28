<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Voice\Ivr\Resource1\Scenarios\Get;

use \InfobipSDK\DTOs\DialOptions;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Dial extends DTO
{
    #[Format('int32')]
    public int $actionId;

    #[Required]
    public string $dial;

    public DialOptions $options;
}
