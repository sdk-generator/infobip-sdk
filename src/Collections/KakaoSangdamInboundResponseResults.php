<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\InboundMessageKakaoSangdamInboundContent;
use \TypedArray\TypedCollection;

final class KakaoSangdamInboundResponseResults extends TypedCollection
{
    protected InboundMessageKakaoSangdamInboundContent $type;
}
