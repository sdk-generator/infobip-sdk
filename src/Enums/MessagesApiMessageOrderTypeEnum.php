<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * (WhatsApp specific, required) Type of the goods in the order.
 *
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.MessagesApiMessageOrderType
 * - f30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2.OrderType
 */
enum MessagesApiMessageOrderTypeEnum: string
{
    case DIGITALGOODS = 'DIGITAL_GOODS';
    case PHYSICALGOODS = 'PHYSICAL_GOODS';
}
