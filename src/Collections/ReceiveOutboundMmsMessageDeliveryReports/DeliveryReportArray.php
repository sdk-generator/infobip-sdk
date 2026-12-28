<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ReceiveOutboundMmsMessageDeliveryReports;

use \InfobipSDK\DTOs\ReceiveOutboundMmsMessageDeliveryReports\DeliveryReport;
use \TypedArray\TypedCollection;

final class DeliveryReportArray extends TypedCollection
{
    protected DeliveryReport $type;
}
