<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{RecordingMetadataCallRecordings, RecordingMetadataComposedFiles};
use \SDKRuntime\Models\DTO;

final class RecordingMetadata extends DTO
{
    public RecordingMetadataCallRecordings $callRecordings;

    public RecordingMetadataComposedFiles $composedFiles;
}
