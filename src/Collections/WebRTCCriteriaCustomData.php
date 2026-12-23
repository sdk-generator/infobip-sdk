<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CustomDataEntry;
use \TypedArray\TypedCollection;

final class WebRTCCriteriaCustomData extends TypedCollection
{
    protected CustomDataEntry $type;
}
