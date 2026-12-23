<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RecordedAudioFilesResponseFiles;
use \SDKRuntime\Models\DTO;

final class RecordedAudioFilesResponse extends DTO
{
    public RecordedAudioFilesResponseFiles $files;
}
