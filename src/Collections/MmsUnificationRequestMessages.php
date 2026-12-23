<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MmsUnificationMessage;
use \TypedArray\TypedCollection;

final class MmsUnificationRequestMessages extends TypedCollection
{
    protected MmsUnificationMessage $type;
}
