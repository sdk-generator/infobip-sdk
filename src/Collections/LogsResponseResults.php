<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\LogsReport;
use \TypedArray\TypedCollection;

final class LogsResponseResults extends TypedCollection
{
    protected LogsReport $type;
}
