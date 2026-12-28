<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Logo;

use \InfobipSDK\DTOs\Logo\Attachment;
use \TypedArray\TypedCollection;

final class AttachmentArray extends TypedCollection
{
    protected Attachment $type;
}
