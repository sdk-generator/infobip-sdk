<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Indicates current status of the recording file being uploaded via SFTP.
 *
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.SftpUploadStatus
 */
enum SftpUploadStatusEnum: string
{
    case FAILED = 'FAILED';
    case UPLOADED = 'UPLOADED';
    case UPLOADING = 'UPLOADING';
}
