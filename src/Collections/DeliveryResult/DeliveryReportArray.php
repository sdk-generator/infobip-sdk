<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\DeliveryResult;

use \InfobipSDK\DTOs\DeliveryResult\DeliveryReport;
use \TypedArray\TypedCollection;

final class DeliveryReportArray extends TypedCollection
{
    protected DeliveryReport $type;
}
