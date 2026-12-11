<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Key type to identify the pix user’s account.
 *
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.MessagesApiMessageBrazilPixDcPaymentContentKeyType
 * - f30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2.PixKeyType
 */
enum MessagesApiMessageBrazilPixDcPaymentContentKeyTypeEnum: string
{
    case CNPJ = 'CNPJ';
    case CPF = 'CPF';
    case EMAIL = 'EMAIL';
    case EVP = 'EVP';
    case PHONE = 'PHONE';
}
