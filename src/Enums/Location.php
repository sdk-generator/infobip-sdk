<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Location: string
{
    case HOSTED = 'HOSTED';
    case UPLOADED = 'UPLOADED';
    case UPLOADING = 'UPLOADING';
}
