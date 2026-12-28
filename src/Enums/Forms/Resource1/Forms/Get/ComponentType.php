<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Forms\Resource1\Forms\Get;

enum ComponentType: string
{
    case APPLEBOOLEAN = 'APPLE_BOOLEAN';
    case APPLESPLASH = 'APPLE_SPLASH';
    case CHECKBOX = 'CHECKBOX';
    case CHECKBOXGROUP = 'CHECKBOX_GROUP';
    case DATE = 'DATE';
    case DATETIME = 'DATETIME';
    case DESCRIPTION = 'DESCRIPTION';
    case DROPDOWN = 'DROPDOWN';
    case EMAIL = 'EMAIL';
    case MSISDN = 'MSISDN';
    case NUMBER = 'NUMBER';
    case RADIOBUTTON = 'RADIOBUTTON';
    case SUBMITBUTTON = 'SUBMIT_BUTTON';
    case TEXT = 'TEXT';
    case TEXTAREA = 'TEXTAREA';
    case TITLE = 'TITLE';
    case WHATSAPPBODY = 'WHATSAPP_BODY';
    case WHATSAPPHEADING = 'WHATSAPP_HEADING';
    case WHATSAPPSCREEN = 'WHATSAPP_SCREEN';
    case WHATSAPPSUBHEADING = 'WHATSAPP_SUBHEADING';
}
