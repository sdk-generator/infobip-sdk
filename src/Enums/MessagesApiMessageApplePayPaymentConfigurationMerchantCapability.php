<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiMessageApplePayPaymentConfigurationMerchantCapability: string
{
    case N3DS = '3DS';
    case CREDIT = 'CREDIT';
    case DEBIT = 'DEBIT';
    case EMV = 'EMV';
}
