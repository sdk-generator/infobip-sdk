<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RequestContactInfoButtonApiDataType: string
{
    case CATALOG = 'CATALOG';
    case COPYCODE = 'COPY_CODE';
    case FLOW = 'FLOW';
    case MULTIPRODUCT = 'MULTI_PRODUCT';
    case ORDERDETAILS = 'ORDER_DETAILS';
    case PHONENUMBER = 'PHONE_NUMBER';
    case QUICKREPLY = 'QUICK_REPLY';
    case REQUESTCONTACTINFO = 'REQUEST_CONTACT_INFO';
    case URL = 'URL';
    case VOICECALL = 'VOICE_CALL';
}
