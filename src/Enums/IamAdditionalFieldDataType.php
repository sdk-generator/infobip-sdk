<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum IamAdditionalFieldDataType: string
{
    case BOOLEAN = 'BOOLEAN';
    case DATE = 'DATE';
    case DATETIME = 'DATE_TIME';
    case DECIMAL = 'DECIMAL';
    case INTEGER = 'INTEGER';
    case LISTOFOBJECTS = 'LIST_OF_OBJECTS';
    case STRINGModel = 'STRING';
}
