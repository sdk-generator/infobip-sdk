<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\DeliveryReport;
use \TypedArray\TypedCollection;

final class WhatsappDlrReportsResponseResults extends TypedCollection
{
    protected DeliveryReport $type;
}
