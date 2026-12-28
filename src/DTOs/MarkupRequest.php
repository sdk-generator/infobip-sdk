<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\MarkupRequest\MachineDetection;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class MarkupRequest extends DTO
{
    #[Required]
    public Callback $callback;

    #[Format('int32'), Range(max: 60)]
    public int $connectTimeout;

    #[Required]
    public CallEndpoint $endpoint;

    public string $externalId;

    #[Required]
    public string $from;

    public MachineDetection $machineDetection;

    #[Format('int32')]
    public int $maxDuration;

    public string $notifyUrl;
}
