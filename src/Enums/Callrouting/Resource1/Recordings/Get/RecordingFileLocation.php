<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Callrouting\Resource1\Recordings\Get;

enum RecordingFileLocation: string
{
    case HOSTED = 'HOSTED';
    case UPLOADED = 'UPLOADED';
    case UPLOADING = 'UPLOADING';
}
