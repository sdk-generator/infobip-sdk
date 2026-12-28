<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Sms\Resource3\Reports\Get;

use \InfobipSDK\DTOs\Sms\Resource3\Reports\Get\DeliveryReport;
use \TypedArray\TypedCollection;

final class DeliveryReportArray extends TypedCollection
{
    protected DeliveryReport $type;
}
