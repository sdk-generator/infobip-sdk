<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ConferenceRequest extends DTO
{
    #[Required]
    public string $callsConfigurationId;

    #[Format('int32')]
    public int $maxDuration;

    public string $name;

    public Platform2 $platform;

    public ConferenceRecordingRequest $recording;
}
