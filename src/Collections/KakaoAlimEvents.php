<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Event6;
use \TypedArray\TypedCollection;

final class KakaoAlimEvents extends TypedCollection
{
    protected Event6 $type;
}
