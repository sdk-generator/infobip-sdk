<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MoReportResult;
use \TypedArray\TypedCollection;

final class MoReportsResponseResults extends TypedCollection
{
    protected MoReportResult $type;
}
