<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum FieldTypeApiModel: string
{
    case CARD = 'CARD';
    case CHECKBOX = 'CHECKBOX';
    case DATE = 'DATE';
    case DECIMALNUMBER = 'DECIMALNUMBER';
    case DROPDOWN = 'DROPDOWN';
    case INTNUMBER = 'INTNUMBER';
    case MULTILINE = 'MULTILINE';
    case REGEX = 'REGEX';
    case TEXT = 'TEXT';
}
