<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\WebhookPayload;

use \InfobipSDK\Collections\Strings;
use \TypedArray\TypedCollection;

final class Attachment extends TypedCollection
{
    protected Strings $type;
}
