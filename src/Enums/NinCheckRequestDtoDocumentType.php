<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum NinCheckRequestDtoDocumentType: string
{
    case CC = 'CC';
    case CE = 'CE';
    case NIT = 'NIT';
}
