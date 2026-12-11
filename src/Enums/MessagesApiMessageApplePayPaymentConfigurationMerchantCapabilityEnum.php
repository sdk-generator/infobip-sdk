<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * An array of payment capabilities supported by the merchant. The array must include 3DS.
 *
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.MessagesApiMessageApplePayPaymentConfigurationMerchantCapability
 * - 91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14.MerchantCapability
 */
enum MessagesApiMessageApplePayPaymentConfigurationMerchantCapabilityEnum: string
{
    case Value3DS = '3DS';
    case CREDIT = 'CREDIT';
    case DEBIT = 'DEBIT';
    case EMV = 'EMV';
}
