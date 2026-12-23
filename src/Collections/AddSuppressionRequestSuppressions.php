<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\AddSuppression;
use \TypedArray\TypedCollection;

final class AddSuppressionRequestSuppressions extends TypedCollection
{
    protected AddSuppression $type;
}
