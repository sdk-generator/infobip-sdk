<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\RecordedFile;

enum RecordingFileLocation: string
{
    case HOSTED = 'HOSTED';
    case UPLOADED = 'UPLOADED';
    case UPLOADING = 'UPLOADING';
}
