<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class FileAudioSourceWithDefaultOptionApiModel extends DTO
{
    public bool $enabled;

    public FileAudioSourceApiModel $fileAudioSource;

    public bool $useDefault;
}
