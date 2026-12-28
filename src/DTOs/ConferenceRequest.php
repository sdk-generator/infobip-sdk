<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Calls\Resource1\Bulks\Post\Platform;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ConferenceRequest extends DTO
{
    #[Required]
    public string $callsConfigurationId;

    #[Format('int32')]
    public int $maxDuration;

    public string $name;

    public Platform $platform;

    public ConferenceRecordingRequest $recording;
}
