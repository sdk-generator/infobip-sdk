<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ConferenceLogResponse;
use \TypedArray\TypedCollection;

final class ConferenceLogPageResults extends TypedCollection
{
    protected ConferenceLogResponse $type;
}
