<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of the requirement.
 *
 * Used by:
 * - c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.FieldType
 */
enum FieldTypeEnum: string
{
    case DOCUMENT = 'DOCUMENT';
    case EMAIL = 'EMAIL';
    case GSM = 'GSM';
    case INTEGER = 'INTEGER';
    case TEXT = 'TEXT';
    case URL = 'URL';
}
