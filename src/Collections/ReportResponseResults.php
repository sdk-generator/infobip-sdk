<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Report;
use \TypedArray\TypedCollection;

final class ReportResponseResults extends TypedCollection
{
    protected Report $type;
}
