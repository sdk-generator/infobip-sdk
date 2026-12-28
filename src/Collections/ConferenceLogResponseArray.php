<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ConferenceLogResponse;
use \TypedArray\TypedCollection;

final class ConferenceLogResponseArray extends TypedCollection
{
    protected ConferenceLogResponse $type;
}
