<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\SeenResult;

use \InfobipSDK\DTOs\SeenResult\SeenReport;
use \TypedArray\TypedCollection;

final class SeenReportArray extends TypedCollection
{
    protected SeenReport $type;
}
