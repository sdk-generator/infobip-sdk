<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Certificate status. Represents a certificate state and indicates whether the certificate can be used.
 * PROCESSING means certificate is being synced on Infobip Platform and cannot be use for notification events.
 * READY means certificate is synced and notification events can be sent to webhook using the certificate.
 * EXPIRED means certificate cannot be used because validity date is in the past.
 *
 * Used by:
 * - 6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f.CertificateStatus
 */
enum CertificateStatusEnum: string
{
    case EXPIRED = 'EXPIRED';
    case PROCESSING = 'PROCESSING';
    case READY = 'READY';
}
