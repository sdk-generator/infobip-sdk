<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\KakaoSangdamMessage;
use \TypedArray\TypedCollection;

final class KakaoSangdamRequestMessages extends TypedCollection
{
    protected KakaoSangdamMessage $type;
}
