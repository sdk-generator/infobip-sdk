<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Status of the data export request.
 *
 * Used by:
 * - a389f65d9a8b852c007cdb5a24c983f5c2dc5fa67bb655d3284926dc5c3ce095.RequestStatus
 */
enum RequestStatusEnum: string
{
    case CANCELLEDBYCUSTOMER = 'CANCELLED_BY_CUSTOMER';
    case COMPLETEDSUCCESSFULLY = 'COMPLETED_SUCCESSFULLY';
    case FAILEDAFTERMAXRETRIES = 'FAILED_AFTER_MAX_RETRIES';
    case FAILEDAWAITINGRETRY = 'FAILED_AWAITING_RETRY';
    case INPROGRESS = 'IN_PROGRESS';
    case SUBMITTED = 'SUBMITTED';
}
