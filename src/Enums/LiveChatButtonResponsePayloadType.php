<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum LiveChatButtonResponsePayloadType: string
{
    case POSTBACK = 'POSTBACK';
    case URL = 'URL';
}
