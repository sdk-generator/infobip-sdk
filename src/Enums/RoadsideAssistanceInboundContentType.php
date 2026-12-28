<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RoadsideAssistanceInboundContentType: string
{
    case LOCATION = 'LOCATION';
    case REQUEST = 'REQUEST';
    case STATUS = 'STATUS';
    case TEXT = 'TEXT';
}
