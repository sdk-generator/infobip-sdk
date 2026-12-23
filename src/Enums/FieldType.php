<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum FieldType: string
{
    case DOCUMENT = 'DOCUMENT';
    case EMAIL = 'EMAIL';
    case GSM = 'GSM';
    case INTEGER = 'INTEGER';
    case TEXT = 'TEXT';
    case URL = 'URL';
}
