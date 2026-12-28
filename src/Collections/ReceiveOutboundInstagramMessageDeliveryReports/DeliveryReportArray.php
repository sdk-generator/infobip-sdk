<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ReceiveOutboundInstagramMessageDeliveryReports;

use \InfobipSDK\DTOs\ReceiveOutboundInstagramMessageDeliveryReports\DeliveryReport;
use \TypedArray\TypedCollection;

final class DeliveryReportArray extends TypedCollection
{
    protected DeliveryReport $type;
}
