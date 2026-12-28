<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\StandardVoiceResponse;

use \InfobipSDK\DTOs\StandardVoiceResponse\ResponseDetails;
use \TypedArray\TypedCollection;

final class ResponseDetailsArray extends TypedCollection
{
    protected ResponseDetails $type;
}
