<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Status of the test number. It'll be updated by Infobip platform automatically and notification about test number status update will be sent to client's webhook. Following statuses are available:
 * * `PENDING`: Test device registration is pending until 3rd party action will be executed.
 * * `WAITING_FOR_TESTER_ACCEPTANCE`: Waiting for user to accept request to become a tester.
 * * `APPROVED`: User has accepted to become a tester and test messages can be sent to that number.
 * * `EXPIRED`: If user does not accept invitation within 24h, status of test number will be moved to EXPIRED.
 * * `UNSUPPORTED`: Test number is not supported for RCS traffic.
 * * `FAILED`: Failed mostly because of some internal service error during request processing. Please contact support.
 *
 * Used by:
 * - c4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913.RcsTestDeviceStatus
 */
enum RcsTestDeviceStatusEnum: string
{
    case APPROVED = 'APPROVED';
    case EXPIRED = 'EXPIRED';
    case FAILED = 'FAILED';
    case PENDING = 'PENDING';
    case UNSUPPORTED = 'UNSUPPORTED';
    case WAITINGFORTESTERACCEPTANCE = 'WAITING_FOR_TESTER_ACCEPTANCE';
}
