<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ActionConferenceRequest extends DTO
{
    #[Format('int32')]
    public int $maxDuration;

    public string $name;

    public ConferenceRecordingRequest $recording;
}
