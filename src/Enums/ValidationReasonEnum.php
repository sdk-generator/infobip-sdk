<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Reason is provided when validMailbox status is unknown.
 * 1. INBOX_FULL - The user quota exceeded / The user inbox is full / The user doesn't accept any more requests.
 * 2. UNEXPECTED_FAILURE - The mail Server returned a temporary error.
 * 3. THROTTLED - The mail server is not allowing us momentarily because of too many requests.
 * 4. TIMED_OUT - The mail Server took a longer time to respond / there was a delay in the network.
 * 5. TEMP_REJECTION - Mail server temporarily rejected.
 * 6. UNABLE_TO_CONNECT - Unable to connect to the Mail Server.
 *
 * Used by:
 * - 45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffff.ValidationReason
 */
enum ValidationReasonEnum: string
{
    case INBOXFULL = 'INBOX_FULL';
    case TEMPREJECTION = 'TEMP_REJECTION';
    case THROTTLED = 'THROTTLED';
    case TIMEDOUT = 'TIMED_OUT';
    case UNABLETOCONNECT = 'UNABLE_TO_CONNECT';
    case UNEXPECTEDFAILURE = 'UNEXPECTED_FAILURE';
}
