<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CustomDataEntry;
use \TypedArray\TypedCollection;

final class WhatsAppCriteriaCustomData extends TypedCollection
{
    protected CustomDataEntry $type;
}
