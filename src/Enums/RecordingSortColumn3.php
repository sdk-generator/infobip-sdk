<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RecordingSortColumn3: string
{
    case CALLTYPE = 'CALL_TYPE';
    case ENDTIME = 'END_TIME';
    case ROOMID = 'ROOM_ID';
    case ROOMNAME = 'ROOM_NAME';
    case STARTTIME = 'START_TIME';
}
