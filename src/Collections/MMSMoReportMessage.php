<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MmsMoMessagePart;
use \TypedArray\TypedCollection;

final class MMSMoReportMessage extends TypedCollection
{
    protected MmsMoMessagePart $type;
}
