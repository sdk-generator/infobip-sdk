<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordingType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Recording extends DTO
{
    public StringMap $customData;

    #[Pattern('^[a-zA-Z0-9_\\-]*$'), Length(min: 1, max: 100)]
    public string $filePrefix;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordingComposition $recordingComposition;

    #[Required]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordingType $recordingType;
}
