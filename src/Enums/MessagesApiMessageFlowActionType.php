<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiMessageFlowActionType: string
{
    case DATAEXCHANGE = 'DATA_EXCHANGE';
    case NAVIGATE = 'NAVIGATE';
}
