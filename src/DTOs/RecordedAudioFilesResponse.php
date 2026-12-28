<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RecordedIvrFileArray;
use \SDKRuntime\Models\DTO;

final class RecordedAudioFilesResponse extends DTO
{
    public RecordedIvrFileArray $files;
}
