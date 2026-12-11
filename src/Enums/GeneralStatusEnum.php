<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Specifies the general status code groups.
 *
 * For the list of possible values, refer to
 * [general status codes](https://www.infobip.com/docs/essentials/response-status-and-error-codes#general-error-codes).
 *
 * Used by:
 * - 99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2.GeneralStatus
 */
enum GeneralStatusEnum: string
{
    case DELIVERED = 'DELIVERED';
    case EXPIRED = 'EXPIRED';
    case PENDING = 'PENDING';
    case REJECTED = 'REJECTED';
    case UNDELIVERABLE = 'UNDELIVERABLE';
}
