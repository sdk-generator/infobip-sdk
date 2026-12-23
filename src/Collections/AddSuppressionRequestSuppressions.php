<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\AddSuppression;
use \TypedArray\TypedCollection;

final class AddSuppressionRequestSuppressions extends TypedCollection
{
    protected AddSuppression $type;
}
