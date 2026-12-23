<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CallRoutingRecordingApiResponse;
use \TypedArray\TypedCollection;

final class CallRoutingRecordingPageResults extends TypedCollection
{
    protected CallRoutingRecordingApiResponse $type;
}
