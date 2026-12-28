<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MmsConfiguration;
use \TypedArray\TypedCollection;

final class MmsConfigurationArray extends TypedCollection
{
    protected MmsConfiguration $type;
}
