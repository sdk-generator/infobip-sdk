<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RcsSeenReport;
use \TypedArray\TypedCollection;

final class RcsSeenReportsResults extends TypedCollection
{
    protected RcsSeenReport $type;
}
