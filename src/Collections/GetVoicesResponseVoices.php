<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SynthesisVoiceResponse;
use \TypedArray\TypedCollection;

final class GetVoicesResponseVoices extends TypedCollection
{
    protected SynthesisVoiceResponse $type;
}
