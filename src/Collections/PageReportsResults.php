<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ReportLineItem;
use \TypedArray\TypedCollection;

final class PageReportsResults extends TypedCollection
{
    protected ReportLineItem $type;
}
