<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{PublicCallRecordingArray, PublicRecordingFileArray};
use \SDKRuntime\Models\DTO;

final class ConferenceRecordingLog extends DTO
{
    public PublicCallRecordingArray $callRecordings;

    public PublicRecordingFileArray $composedFiles;
}
