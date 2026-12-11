<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.MessagesApiMessageFlowActionType
 * - f30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2.InteractiveFlowAction
 * - f9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16bea.FlowButtonApiData.FlowAction
 */
enum MessagesApiMessageFlowActionTypeEnum: string
{
    case DATAEXCHANGE = 'DATA_EXCHANGE';
    case NAVIGATE = 'NAVIGATE';
}
