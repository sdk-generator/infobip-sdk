<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RecordingFileLocation2: string
{
    case HOSTED = 'HOSTED';
    case UPLOADED = 'UPLOADED';
    case UPLOADING = 'UPLOADING';
}
