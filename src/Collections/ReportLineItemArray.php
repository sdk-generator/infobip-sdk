<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ReportLineItem;
use \TypedArray\TypedCollection;

final class ReportLineItemArray extends TypedCollection
{
    protected ReportLineItem $type;
}
