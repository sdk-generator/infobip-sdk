<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{MachineDetectionModeType, MarkupHttpMethod};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AsyncMachineDetectionMode extends DTO
{
    public MachineDetectionModeType $type;

    #[Length(min: 1)]
    public string $asyncUrl;

    public MarkupHttpMethod $asyncUrlMethod;
}
