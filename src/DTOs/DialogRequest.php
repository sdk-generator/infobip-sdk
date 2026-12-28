<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class DialogRequest extends DTO
{
    public DialogCallRequest $childCallRequest;

    #[Format('int32')]
    public int $maxDuration;

    #[Required, Length(max: 128)]
    public string $parentCallId;

    public DialogPropagationOptions $propagationOptions;

    public DialogRecordingRequest $recording;
}
