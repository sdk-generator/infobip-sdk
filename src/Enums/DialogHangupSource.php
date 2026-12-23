<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum DialogHangupSource: string
{
    case API = 'API';
    case CHILDENDPOINT = 'CHILD_ENDPOINT';
    case PARENTENDPOINT = 'PARENT_ENDPOINT';
    case PLATFORM = 'PLATFORM';
}
