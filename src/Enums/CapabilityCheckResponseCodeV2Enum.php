<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The result of the RCS capability check for the specified phone number. Following codes are available:
 * * `ENABLED`: The number can receive RCS messages from the specified sender.
 * * `UNREACHABLE`: The number cannot receive RCS messages from the specified sender.
 * * `REJECTED_NETWORK`: Message not sent, network not allowed.
 * * `REJECTED_ROUTE_NOT_AVAILABLE`: Route not available for that sender.
 * * `REQUEST_FAILED`: External problems during capability check
 * * `PROCESSING_ERROR`: The results for the number couldn’t be processed. Please try again.
 * * `INVALID_DESTINATION_ADDRESS`: Number provided in wrong format.
 * * `UNKNOWN_CODE`: Unknown error. Contact with support.
 *
 * Used by:
 * - b839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62.CapabilityCheckResponseCodeV2
 */
enum CapabilityCheckResponseCodeV2Enum: string
{
    case ENABLED = 'ENABLED';
    case INVALIDDESTINATIONADDRESS = 'INVALID_DESTINATION_ADDRESS';
    case PROCESSINGERROR = 'PROCESSING_ERROR';
    case REJECTEDNETWORK = 'REJECTED_NETWORK';
    case REJECTEDROUTENOTAVAILABLE = 'REJECTED_ROUTE_NOT_AVAILABLE';
    case REQUESTFAILED = 'REQUEST_FAILED';
    case UNKNOWNCODE = 'UNKNOWN_CODE';
    case UNREACHABLE = 'UNREACHABLE';
}
