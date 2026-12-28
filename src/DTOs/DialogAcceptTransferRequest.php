<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class DialogAcceptTransferRequest extends DTO
{
    public bool $finalizeTransferOnFailure;

    #[Format('int32')]
    public int $maxDuration;

    public DialogPropagationOptions $propagationOptions;

    public DialogRecordingRequest $recording;

    #[Required]
    public DialogCallRequest $targetCallRequest;
}
