<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiMessageBrazilPixDcPaymentContentKeyType: string
{
    case CNPJ = 'CNPJ';
    case CPF = 'CPF';
    case EMAIL = 'EMAIL';
    case EVP = 'EVP';
    case PHONE = 'PHONE';
}
