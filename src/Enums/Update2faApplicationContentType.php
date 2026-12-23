<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Update2faApplicationContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
