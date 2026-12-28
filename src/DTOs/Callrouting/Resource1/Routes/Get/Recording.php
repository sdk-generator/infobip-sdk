<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Callrouting\Resource1\Routes\Get;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\DTOs\RecordingComposition;
use \InfobipSDK\Enums\RecordingType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Recording extends DTO
{
    public StringMap $customData;

    #[Pattern('^[a-zA-Z0-9_\\-]*$'), Length(min: 1, max: 100)]
    public string $filePrefix;

    public RecordingComposition $recordingComposition;

    #[Required]
    public RecordingType $recordingType;
}
