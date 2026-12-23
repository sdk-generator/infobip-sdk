<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MoReportResult;
use \TypedArray\TypedCollection;

final class MoReportsResponseResults extends TypedCollection
{
    protected MoReportResult $type;
}
