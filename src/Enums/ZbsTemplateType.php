<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ZbsTemplateType: string
{
    case AUTHENTICATION = 'AUTHENTICATION';
    case CUSTOM = 'CUSTOM';
    case PAYMENTREQUEST = 'PAYMENT_REQUEST';
    case SERVICEREVIEW = 'SERVICE_REVIEW';
    case VOUCHER = 'VOUCHER';
}
