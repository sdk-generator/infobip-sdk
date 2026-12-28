<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TemplateParameterType: string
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
