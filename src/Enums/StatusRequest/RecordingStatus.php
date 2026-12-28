<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\StatusRequest;

enum RecordingStatus: string
{
    case FAILED = 'FAILED';
    case HOSTED = 'HOSTED';
    case SFTP = 'SFTP';
}
