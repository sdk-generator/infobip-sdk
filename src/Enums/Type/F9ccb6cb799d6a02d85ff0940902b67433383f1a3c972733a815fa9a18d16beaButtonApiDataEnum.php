<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Type;

/**
 * Used by:
 * - f9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16bea.ButtonApiData.Type
 */
enum F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaButtonApiDataEnum: string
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
