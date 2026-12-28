<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\SeenReports;

use \InfobipSDK\DTOs\SeenReports\SeenReport;
use \TypedArray\TypedCollection;

final class SeenReportArray extends TypedCollection
{
    protected SeenReport $type;
}
