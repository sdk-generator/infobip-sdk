<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiMessageFormPageType: string
{
    case DATEPICKER = 'DATE_PICKER';
    case INPUT = 'INPUT';
    case INTRO = 'INTRO';
    case PICKER = 'PICKER';
    case SELECT = 'SELECT';
}
