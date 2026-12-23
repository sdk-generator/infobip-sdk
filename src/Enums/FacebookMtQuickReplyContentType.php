<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum FacebookMtQuickReplyContentType: string
{
    case EMAIL = 'EMAIL';
    case PHONENUMBER = 'PHONE_NUMBER';
    case TEXT = 'TEXT';
}
