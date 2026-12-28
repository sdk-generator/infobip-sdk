<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ReceiveOutboundKakaoAlimMessageDeliveryReports;

use \InfobipSDK\DTOs\ReceiveOutboundKakaoAlimMessageDeliveryReports\DeliveryReport;
use \TypedArray\TypedCollection;

final class DeliveryReportArray extends TypedCollection
{
    protected DeliveryReport $type;
}
