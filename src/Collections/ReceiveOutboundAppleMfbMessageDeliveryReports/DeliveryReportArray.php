<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ReceiveOutboundAppleMfbMessageDeliveryReports;

use \InfobipSDK\DTOs\ReceiveOutboundAppleMfbMessageDeliveryReports\DeliveryReport;
use \TypedArray\TypedCollection;

final class DeliveryReportArray extends TypedCollection
{
    protected DeliveryReport $type;
}
