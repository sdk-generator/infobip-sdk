<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\KakaoAlimMessage;
use \TypedArray\TypedCollection;

final class KakaoAlimRequestMessages extends TypedCollection
{
    protected KakaoAlimMessage $type;
}
