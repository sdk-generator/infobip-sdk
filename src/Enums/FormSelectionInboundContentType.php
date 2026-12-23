<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum FormSelectionInboundContentType: string
{
    case DATEPICKER = 'DATE_PICKER';
    case INPUT = 'INPUT';
    case MULTISELECT = 'MULTI_SELECT';
    case PICKER = 'PICKER';
    case SELECT = 'SELECT';
}
