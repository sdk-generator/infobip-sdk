<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of person associated with this event.
 *
 * Used by:
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.EventPayloadPersonCreatedRawPayload.PersonType
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.PersonDeletedPayload.PersonType
 */
enum PersonTypeEnum: string
{
    case AGENT = 'AGENT';
    case CUSTOMER = 'CUSTOMER';
    case LEAD = 'LEAD';
}
