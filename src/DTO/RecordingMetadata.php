<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{RecordingMetadataCallRecordings, RecordingMetadataComposedFiles};
use \SDKRuntime\Models\DTO;

final class RecordingMetadata extends DTO
{
    public RecordingMetadataCallRecordings $callRecordings;

    public RecordingMetadataComposedFiles $composedFiles;
}
