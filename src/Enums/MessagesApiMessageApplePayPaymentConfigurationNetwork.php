<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiMessageApplePayPaymentConfigurationNetwork: string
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
