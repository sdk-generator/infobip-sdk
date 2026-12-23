<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\DCQLCredentialMapItem;
use \TypedArray\TypedMap;

final class DCQLCredentialMap extends TypedMap
{
    protected DCQLCredentialMapItem $type;
}
