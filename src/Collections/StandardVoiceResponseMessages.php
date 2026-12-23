<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\VoiceResponseDetails;
use \TypedArray\TypedCollection;

final class StandardVoiceResponseMessages extends TypedCollection
{
    protected VoiceResponseDetails $type;
}
