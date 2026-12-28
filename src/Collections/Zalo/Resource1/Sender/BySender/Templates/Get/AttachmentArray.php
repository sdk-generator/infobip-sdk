<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Zalo\Resource1\Sender\BySender\Templates\Get;

use \InfobipSDK\DTOs\Zalo\Resource1\Sender\BySender\Templates\Get\Attachment;
use \TypedArray\TypedCollection;

final class AttachmentArray extends TypedCollection
{
    protected Attachment $type;
}
