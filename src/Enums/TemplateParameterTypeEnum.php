<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of the parameter.
 *
 * Used by:
 * - 6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5.TemplateParameterType
 */
enum TemplateParameterTypeEnum: string
{
    case ADDRESS = 'ADDRESS';
    case BANKTRANSFERNOTE = 'BANK_TRANSFER_NOTE';
    case CODE = 'CODE';
    case CONTACTINFORMATION = 'CONTACT_INFORMATION';
    case CURRENCYVND = 'CURRENCY_VND';
    case CUSTOMERNAME = 'CUSTOMER_NAME';
    case CUSTOMLABELS = 'CUSTOM_LABELS';
    case GENDERTITLE = 'GENDER_TITLE';
    case OTP = 'OTP';
    case PHONENUMBER = 'PHONE_NUMBER';
    case PRODUCTNAMEBRAND = 'PRODUCT_NAME_BRAND';
    case QUANTITYAMOUNT = 'QUANTITY_AMOUNT';
    case TIME = 'TIME';
    case TRADINGSTATUS = 'TRADING_STATUS';
    case URL = 'URL';
}
