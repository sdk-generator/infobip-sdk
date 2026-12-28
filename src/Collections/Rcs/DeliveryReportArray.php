<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Rcs;

use \InfobipSDK\DTOs\Rcs\DeliveryReport;
use \TypedArray\TypedCollection;

final class DeliveryReportArray extends TypedCollection
{
    protected DeliveryReport $type;
}
