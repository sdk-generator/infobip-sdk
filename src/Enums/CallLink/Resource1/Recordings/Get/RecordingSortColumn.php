<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\CallLink\Resource1\Recordings\Get;

enum RecordingSortColumn: string
{
    case CALLLINKCONFIGID = 'CALL_LINK_CONFIG_ID';
    case CALLLINKID = 'CALL_LINK_ID';
    case DESTINATIONDATA = 'DESTINATION_DATA';
    case DESTINATIONTYPE = 'DESTINATION_TYPE';
    case STARTTIMEAFTER = 'START_TIME_AFTER';
    case STARTTIMEBEFORE = 'START_TIME_BEFORE';
}
