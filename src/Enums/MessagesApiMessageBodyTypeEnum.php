<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.MessagesApiMessageBodyType
 */
enum MessagesApiMessageBodyTypeEnum: string
{
    case AUTHENTICATIONREQUEST = 'AUTHENTICATION_REQUEST';
    case CAROUSEL = 'CAROUSEL';
    case CONTACT = 'CONTACT';
    case DOCUMENT = 'DOCUMENT';
    case FLOW = 'FLOW';
    case FORM = 'FORM';
    case IMAGE = 'IMAGE';
    case LIST_ = 'LIST';
    case LOCATION = 'LOCATION';
    case MIXED_ = 'MIXED';
    case ORDERREQUEST = 'ORDER_REQUEST';
    case ORDERSTATUS = 'ORDER_STATUS';
    case PRODUCT = 'PRODUCT';
    case RICHLINK = 'RICH_LINK';
    case STICKER = 'STICKER';
    case TEXT = 'TEXT';
    case TIMEPICKER = 'TIME_PICKER';
    case VIDEO = 'VIDEO';
}
