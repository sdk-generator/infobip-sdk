<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\KakaoAlimMessage;
use \TypedArray\TypedCollection;

final class KakaoAlimRequestMessages extends TypedCollection
{
    protected KakaoAlimMessage $type;
}
