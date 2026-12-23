<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum DeleteCompaniesContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
