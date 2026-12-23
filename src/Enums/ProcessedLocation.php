<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ProcessedLocation: string
{
    case HOSTED = 'HOSTED';
    case UPLOADED = 'UPLOADED';
    case UPLOADING = 'UPLOADING';
}
