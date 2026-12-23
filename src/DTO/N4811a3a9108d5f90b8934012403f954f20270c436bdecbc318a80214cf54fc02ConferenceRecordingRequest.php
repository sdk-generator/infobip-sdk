<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\{
    N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordingType,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611VideoRecordingQuality
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N4811a3a9108d5f90b8934012403f954f20270c436bdecbc318a80214cf54fc02ConferenceRecordingRequest extends DTO
{
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ConferenceComposition $conferenceComposition;

    public StringMap $customData;

    public string $filePrefix;

    #[Required]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordingType $recordingType;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611VideoRecordingQuality $videoRecordingQuality;
}
