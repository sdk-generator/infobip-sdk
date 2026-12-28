<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\ReceiveWhatsappDeliveryReports\Post;

use \InfobipSDK\DTOs\Webhooks\ReceiveWhatsappDeliveryReports\Post\DeliveryReport;
use \TypedArray\TypedCollection;

final class DeliveryReportArray extends TypedCollection
{
    protected DeliveryReport $type;
}
