<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\KakaoAlimSubscriptionRequest;

use \InfobipSDK\Enums\SimpleKakaoAlimEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleKakaoAlimEvents $type;
}
