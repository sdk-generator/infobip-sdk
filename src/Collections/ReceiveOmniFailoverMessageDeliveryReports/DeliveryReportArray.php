<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ReceiveOmniFailoverMessageDeliveryReports;

use \InfobipSDK\DTOs\ReceiveOmniFailoverMessageDeliveryReports\DeliveryReport;
use \TypedArray\TypedCollection;

final class DeliveryReportArray extends TypedCollection
{
    protected DeliveryReport $type;
}
