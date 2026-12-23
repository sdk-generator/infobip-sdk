<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Capability: string
{
    case AUTHENTICATIONREQUEST = 'AUTHENTICATION_REQUEST';
    case FORM = 'FORM';
    case LISTPICKER = 'LIST_PICKER';
    case QUICKREPLY = 'QUICK_REPLY';
    case TIMEPICKER = 'TIME_PICKER';
}
