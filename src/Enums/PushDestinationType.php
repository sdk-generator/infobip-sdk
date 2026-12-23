<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PushDestinationType: string
{
    case EMAIL = 'EMAIL';
    case EXTERNALUSERID = 'EXTERNAL_USER_ID';
    case MULTIPLE = 'MULTIPLE';
    case PHONENUMBER = 'PHONE_NUMBER';
    case REGISTRATION = 'REGISTRATION';
}
