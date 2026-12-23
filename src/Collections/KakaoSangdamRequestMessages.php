<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\KakaoSangdamMessage;
use \TypedArray\TypedCollection;

final class KakaoSangdamRequestMessages extends TypedCollection
{
    protected KakaoSangdamMessage $type;
}
