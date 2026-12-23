<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Result;
use \TypedArray\TypedCollection;

final class WebhookDLRPayloadResults extends TypedCollection
{
    protected Result $type;
}
