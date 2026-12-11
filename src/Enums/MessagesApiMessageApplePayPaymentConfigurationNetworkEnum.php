<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * An array of payment networks supported by the merchant. The array must include one or more of the following values: AMEX, DISCOVER, MASTERCARD, PRIVATE_LABEL or VISA.
 *
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.MessagesApiMessageApplePayPaymentConfigurationNetwork
 * - 91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14.Network
 */
enum MessagesApiMessageApplePayPaymentConfigurationNetworkEnum: string
{
    case AMEX = 'AMEX';
    case CHINAUNIONPAY = 'CHINA_UNION_PAY';
    case DISCOVER = 'DISCOVER';
    case ELECTRON = 'ELECTRON';
    case INTERAC = 'INTERAC';
    case MAESTRO = 'MAESTRO';
    case MASTERCARD = 'MASTERCARD';
    case PRIVATELABEL = 'PRIVATE_LABEL';
    case VISA = 'VISA';
}
