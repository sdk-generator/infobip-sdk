<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\PublicRecordingFile;

enum RecordingFileLocation: string
{
    case HOSTED = 'HOSTED';
    case SFTP = 'SFTP';
}
