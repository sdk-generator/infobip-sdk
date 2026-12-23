<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ResponseDetails;
use \TypedArray\TypedCollection;

final class StandardVoiceResponse2Messages extends TypedCollection
{
    protected ResponseDetails $type;
}
