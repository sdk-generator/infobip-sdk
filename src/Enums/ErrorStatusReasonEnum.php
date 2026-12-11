<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Detailed reason for the REJECTED status:
 * * `REJECTED_INVALID_CONTACT` - Person started to be processed but has been rejected as the contact is not recognized.
 * * `REJECTED_ATTRIBUTE_MISSED` - One of the person's attributes specified in the request does not exist or has spelling error.
 * * `REJECTED_PERSON_ALREADY_IN_FLOW` - Person is already in flow.
 * * `REJECTED_PERSON_NOT_ALLOWED_TO_REENTER` - Person is not allowed to re-enter flow now.
 * * `REJECTED_FLOW_ERROR_UNKNOWN` - Generic flow error.
 * * `REJECTED_NOT_ENOUGH_CREDITS` - Your account is out of credits for further submission. Top up your account. For further assistance in topping up or applying for an online account top-up service, you may contact your Account Manager.
 *
 * Used by:
 * - 900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0.ErrorStatusReason
 */
enum ErrorStatusReasonEnum: string
{
    case REJECTEDATTRIBUTEMISSED = 'REJECTED_ATTRIBUTE_MISSED';
    case REJECTEDCDPERRORUNKNOWN = 'REJECTED_CDP_ERROR_UNKNOWN';
    case REJECTEDFLOWERRORUNKNOWN = 'REJECTED_FLOW_ERROR_UNKNOWN';
    case REJECTEDINVALIDCONTACT = 'REJECTED_INVALID_CONTACT';
    case REJECTEDNOTENOUGHCREDITS = 'REJECTED_NOT_ENOUGH_CREDITS';
    case REJECTEDPERSONINFLOW = 'REJECTED_PERSON_IN_FLOW';
    case REJECTEDPERSONNOTALLOWEDTOREENTER = 'REJECTED_PERSON_NOT_ALLOWED_TO_REENTER';
}
