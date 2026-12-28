<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ReceiveOutboundSmsMessageReportsV3;

use \InfobipSDK\DTOs\ReceiveOutboundSmsMessageReportsV3\DeliveryReport;
use \TypedArray\TypedCollection;

final class DeliveryReportArray extends TypedCollection
{
    protected DeliveryReport $type;
}
