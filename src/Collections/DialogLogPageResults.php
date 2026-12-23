<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\DialogLogResponse;
use \TypedArray\TypedCollection;

final class DialogLogPageResults extends TypedCollection
{
    protected DialogLogResponse $type;
}
