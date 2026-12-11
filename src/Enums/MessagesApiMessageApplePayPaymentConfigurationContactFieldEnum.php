<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The list of shipping or contact information required from the customer to fulfill the order.
 *
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.MessagesApiMessageApplePayPaymentConfigurationContactField
 * - 91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14.ContactField
 */
enum MessagesApiMessageApplePayPaymentConfigurationContactFieldEnum: string
{
    case EMAIL = 'EMAIL';
    case NAME = 'NAME';
    case PHONE = 'PHONE';
    case PHONETICNAME = 'PHONETIC_NAME';
    case POSTALADDRESS = 'POSTAL_ADDRESS';
}
