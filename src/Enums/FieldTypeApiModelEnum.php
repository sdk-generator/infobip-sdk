<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Field type.
 *
 * Used by:
 * - 9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698ab.FieldTypeApiModel
 */
enum FieldTypeApiModelEnum: string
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
