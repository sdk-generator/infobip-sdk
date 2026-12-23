<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum AppleMfbOutboundCustomInteractiveContentType: string
{
    case APPCLIP = 'APP_CLIP';
    case AUTHENTICATIONREQUEST = 'AUTHENTICATION_REQUEST';
    case DOCUMENT = 'DOCUMENT';
    case FORM = 'FORM';
    case IMAGE = 'IMAGE';
    case IMESSAGEAPP = 'IMESSAGE_APP';
    case INVITATION = 'INVITATION';
    case LISTPICKER = 'LIST_PICKER';
    case MEDIA = 'MEDIA';
    case PAYREQUEST = 'PAY_REQUEST';
    case QUICKREPLY = 'QUICK_REPLY';
    case RICHLINK = 'RICH_LINK';
    case TEXT = 'TEXT';
    case TIMEPICKER = 'TIME_PICKER';
    case VIDEO = 'VIDEO';
}
