<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{ExecutionMode, MarkupHttpMethod};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AsyncMachineDetectionMode extends DTO
{
    public ExecutionMode $type;

    #[Length(min: 1)]
    public string $asyncUrl;

    public MarkupHttpMethod $asyncUrlMethod;
}
