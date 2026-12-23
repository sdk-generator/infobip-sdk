<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\InboundMessageKakaoSangdamInboundContent;
use \TypedArray\TypedCollection;

final class KakaoSangdamInboundResponseResults extends TypedCollection
{
    protected InboundMessageKakaoSangdamInboundContent $type;
}
