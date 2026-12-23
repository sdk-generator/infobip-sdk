<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\EmailDeliveryReport;
use \TypedArray\TypedCollection;

final class EmailDeliveryReportsEmailResults extends TypedCollection
{
    protected EmailDeliveryReport $type;
}
