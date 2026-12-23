<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{PublicDialogRecordingCallRecordings, PublicDialogRecordingComposedFiles};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PublicDialogRecording extends DTO
{
    public PublicDialogRecordingCallRecordings $callRecordings;

    public string $callsConfigurationId;

    public PublicDialogRecordingComposedFiles $composedFiles;

    #[Length(max: 128)]
    public string $dialogId;

    public string $endTime;

    public Platform2 $platform;

    public string $startTime;
}
