<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\DeleteSuppression;
use \TypedArray\TypedCollection;

final class DeleteSuppressionRequestSuppressions extends TypedCollection
{
    protected DeleteSuppression $type;
}
