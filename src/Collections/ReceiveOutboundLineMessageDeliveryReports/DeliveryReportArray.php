<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ReceiveOutboundLineMessageDeliveryReports;

use \InfobipSDK\DTOs\ReceiveOutboundLineMessageDeliveryReports\DeliveryReport;
use \TypedArray\TypedCollection;

final class DeliveryReportArray extends TypedCollection
{
    protected DeliveryReport $type;
}
