<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ReceiveOutboundViberMessageDeliveryReports;

use \InfobipSDK\DTOs\ReceiveOutboundViberMessageDeliveryReports\DeliveryReport;
use \TypedArray\TypedCollection;

final class DeliveryReportArray extends TypedCollection
{
    protected DeliveryReport $type;
}
