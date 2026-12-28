<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\N2fa\Resource2\Applications\ByAppId\Email\Messages\ByMsgId\Put;

enum ContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
