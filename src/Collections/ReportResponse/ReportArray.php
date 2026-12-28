<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ReportResponse;

use \InfobipSDK\DTOs\ReportResponse\Report;
use \TypedArray\TypedCollection;

final class ReportArray extends TypedCollection
{
    protected Report $type;
}
