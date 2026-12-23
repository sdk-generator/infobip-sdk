<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MmsMoMessagePart;
use \TypedArray\TypedCollection;

final class MMSMoReportMessage extends TypedCollection
{
    protected MmsMoMessagePart $type;
}
