<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\LogsReport;
use \TypedArray\TypedCollection;

final class LogsResponseResults extends TypedCollection
{
    protected LogsReport $type;
}
