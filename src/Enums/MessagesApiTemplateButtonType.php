<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiTemplateButtonType: string
{
    case ADDCHANNEL = 'ADD_CHANNEL';
    case APPLINK = 'APP_LINK';
    case BOTKEYWORD = 'BOT_KEYWORD';
    case CATALOG = 'CATALOG';
    case CHATBOTSWITCH = 'CHATBOT_SWITCH';
    case COPYCODE = 'COPY_CODE';
    case DELIVERYTRACKING = 'DELIVERY_TRACKING';
    case FLOW = 'FLOW';
    case MESSAGEDELIVERY = 'MESSAGE_DELIVERY';
    case MULTIPRODUCT = 'MULTI_PRODUCT';
    case OPENURL = 'OPEN_URL';
    case PHONENUMBER = 'PHONE_NUMBER';
    case QUICKREPLY = 'QUICK_REPLY';
    case URLWITHTEXT = 'URL_WITH_TEXT';
}
