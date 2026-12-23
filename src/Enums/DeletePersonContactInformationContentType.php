<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum DeletePersonContactInformationContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
