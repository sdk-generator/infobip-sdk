<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SftpUploadStatus: string
{
    case FAILED = 'FAILED';
    case UPLOADED = 'UPLOADED';
    case UPLOADING = 'UPLOADING';
}
