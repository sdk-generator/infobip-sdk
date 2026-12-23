<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Report;
use \TypedArray\TypedCollection;

final class ReportResponseResults extends TypedCollection
{
    protected Report $type;
}
