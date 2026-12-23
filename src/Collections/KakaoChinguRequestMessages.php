<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\KakaoChinguMessage;
use \TypedArray\TypedCollection;

final class KakaoChinguRequestMessages extends TypedCollection
{
    protected KakaoChinguMessage $type;
}
