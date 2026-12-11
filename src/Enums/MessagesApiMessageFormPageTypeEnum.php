<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.MessagesApiMessageFormPageType
 */
enum MessagesApiMessageFormPageTypeEnum: string
{
    case DATEPICKER = 'DATE_PICKER';
    case INPUT = 'INPUT';
    case INTRO = 'INTRO';
    case PICKER = 'PICKER';
    case SELECT = 'SELECT';
}
