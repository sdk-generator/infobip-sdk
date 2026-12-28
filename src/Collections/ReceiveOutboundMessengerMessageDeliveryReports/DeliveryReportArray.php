<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ReceiveOutboundMessengerMessageDeliveryReports;

use \InfobipSDK\DTOs\ReceiveOutboundMessengerMessageDeliveryReports\DeliveryReport;
use \TypedArray\TypedCollection;

final class DeliveryReportArray extends TypedCollection
{
    protected DeliveryReport $type;
}
