<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ReceiveOutboundLineOaMessageDeliveryReports;

use \InfobipSDK\DTOs\ReceiveOutboundLineOaMessageDeliveryReports\DeliveryReport;
use \TypedArray\TypedCollection;

final class DeliveryReportArray extends TypedCollection
{
    protected DeliveryReport $type;
}
