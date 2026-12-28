<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ReceiveOutboundTiktokMessageDeliveryReports;

use \InfobipSDK\DTOs\ReceiveOutboundTiktokMessageDeliveryReports\DeliveryReport;
use \TypedArray\TypedCollection;

final class DeliveryReportArray extends TypedCollection
{
    protected DeliveryReport $type;
}
