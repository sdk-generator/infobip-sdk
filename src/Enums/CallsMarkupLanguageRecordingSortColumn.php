<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CallsMarkupLanguageRecordingSortColumn: string
{
    case CALLID = 'CALL_ID';
    case DIALOGID = 'DIALOG_ID';
    case ENDTIME = 'END_TIME';
    case MARKUPRECORDINGID = 'MARKUP_RECORDING_ID';
    case STARTTIME = 'START_TIME';
}
