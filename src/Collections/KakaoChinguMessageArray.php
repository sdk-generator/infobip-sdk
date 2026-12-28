<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\KakaoChinguMessage;
use \TypedArray\TypedCollection;

final class KakaoChinguMessageArray extends TypedCollection
{
    protected KakaoChinguMessage $type;
}
