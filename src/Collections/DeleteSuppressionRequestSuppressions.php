<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\DeleteSuppression;
use \TypedArray\TypedCollection;

final class DeleteSuppressionRequestSuppressions extends TypedCollection
{
    protected DeleteSuppression $type;
}
