<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\KakaoAlimMessage;
use \TypedArray\TypedCollection;

final class KakaoAlimMessageArray extends TypedCollection
{
    protected KakaoAlimMessage $type;
}
