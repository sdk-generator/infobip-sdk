<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class DialogWithExistingCallsRequest extends DTO
{
    #[Format('int32')]
    public int $maxDuration;

    public DialogPropagationOptions $propagationOptions;

    public DialogRecordingRequest $recording;
}
