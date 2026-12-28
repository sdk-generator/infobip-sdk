<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Voice\Ivr\Resource1\Scenarios\Get;

use \InfobipSDK\DTOs\SayOptions;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Say extends DTO
{
    #[Format('int32')]
    public int $actionId;

    public SayOptions $options;

    #[Required]
    public string $say;
}
