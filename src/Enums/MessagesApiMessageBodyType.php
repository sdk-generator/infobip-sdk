<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiMessageBodyType: string
{
    case AUTHENTICATIONREQUEST = 'AUTHENTICATION_REQUEST';
    case CAROUSEL = 'CAROUSEL';
    case CONTACT = 'CONTACT';
    case DOCUMENT = 'DOCUMENT';
    case FLOW = 'FLOW';
    case FORM = 'FORM';
    case IMAGE = 'IMAGE';
    case LISTModel = 'LIST';
    case LOCATION = 'LOCATION';
    case MIXEDModel = 'MIXED';
    case ORDERREQUEST = 'ORDER_REQUEST';
    case ORDERSTATUS = 'ORDER_STATUS';
    case PRODUCT = 'PRODUCT';
    case RICHLINK = 'RICH_LINK';
    case STICKER = 'STICKER';
    case TEXT = 'TEXT';
    case TIMEPICKER = 'TIME_PICKER';
    case VIDEO = 'VIDEO';
}
