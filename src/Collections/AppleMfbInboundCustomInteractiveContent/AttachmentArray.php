<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\AppleMfbInboundCustomInteractiveContent;

use \InfobipSDK\DTOs\AppleMfbInboundCustomInteractiveContent\Attachment;
use \TypedArray\TypedCollection;

final class AttachmentArray extends TypedCollection
{
    protected Attachment $type;
}
