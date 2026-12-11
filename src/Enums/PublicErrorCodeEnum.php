<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Error code to hang up with. There are rules for using error codes.
 *
 * `NORMAL_HANGUP` - Call needs to be established.
 *
 * `MACHINE_DETECTED` - Call needs to be established and must be `OUTBOUND`.
 *
 * `NO_ANSWER` - Call cannot be established.
 *
 * `BUSY` - Call cannot be established.
 *
 * `CANCELLED` - Call cannot be established.
 *
 * `REJECTED` - Call cannot be established.
 *
 * `FORBIDDEN` - Call cannot be established.
 *
 * `DESTINATION_NOT_FOUND` - Call cannot be established.
 *
 * `DESTINATION_UNAVAILABLE` - Call cannot be established.
 *
 * `INVALID_DESTINATION` - Call cannot be established.
 *
 * `SERVICE_UNAVAILABLE` - Call cannot be established.
 *
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.PublicErrorCode
 */
enum PublicErrorCodeEnum: string
{
    case BUSY = 'BUSY';
    case CANCELLED = 'CANCELLED';
    case DESTINATIONNOTFOUND = 'DESTINATION_NOT_FOUND';
    case DESTINATIONUNAVAILABLE = 'DESTINATION_UNAVAILABLE';
    case FORBIDDEN = 'FORBIDDEN';
    case INVALIDDESTINATION = 'INVALID_DESTINATION';
    case INVALIDREQUEST = 'INVALID_REQUEST';
    case MACHINEDETECTED = 'MACHINE_DETECTED';
    case NORMALHANGUP = 'NORMAL_HANGUP';
    case NOANSWER = 'NO_ANSWER';
    case REJECTED = 'REJECTED';
    case REQUESTTIMEOUT = 'REQUEST_TIMEOUT';
    case SERVICEUNAVAILABLE = 'SERVICE_UNAVAILABLE';
}
