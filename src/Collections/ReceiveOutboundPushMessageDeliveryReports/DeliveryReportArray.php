<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ReceiveOutboundPushMessageDeliveryReports;

use \InfobipSDK\DTOs\ReceiveOutboundPushMessageDeliveryReports\DeliveryReport;
use \TypedArray\TypedCollection;

final class DeliveryReportArray extends TypedCollection
{
    protected DeliveryReport $type;
}
