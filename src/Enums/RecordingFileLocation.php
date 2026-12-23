<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RecordingFileLocation: string
{
    case HOSTED = 'HOSTED';
    case SFTP = 'SFTP';
}
