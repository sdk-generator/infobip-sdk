<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiMoEventFormSelectionType: string
{
    case DATEPICKER = 'DATE_PICKER';
    case INPUT = 'INPUT';
    case PICKER = 'PICKER';
    case SELECT = 'SELECT';
}
