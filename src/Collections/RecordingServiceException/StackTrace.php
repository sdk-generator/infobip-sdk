<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RecordingServiceException;

use \InfobipSDK\DTOs\RecordingServiceException\StackTrace\Item;
use \TypedArray\TypedCollection;

final class StackTrace extends TypedCollection
{
    protected Item $type;
}
