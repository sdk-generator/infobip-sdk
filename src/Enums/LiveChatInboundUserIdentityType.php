<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum LiveChatInboundUserIdentityType: string
{
    case EMAIL = 'EMAIL';
    case EXTERNALID = 'EXTERNAL_ID';
    case PHONE = 'PHONE';
}
