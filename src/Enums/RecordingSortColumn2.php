<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RecordingSortColumn2: string
{
    case CORRELATIONID = 'CORRELATION_ID';
    case ENDPOINTTYPE = 'ENDPOINT_TYPE';
    case ENDTIME = 'END_TIME';
    case ROUTEID = 'ROUTE_ID';
    case STARTTIME = 'START_TIME';
}
