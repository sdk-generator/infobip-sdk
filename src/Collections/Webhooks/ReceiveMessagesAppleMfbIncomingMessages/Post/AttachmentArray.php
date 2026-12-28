<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\ReceiveMessagesAppleMfbIncomingMessages\Post;

use \InfobipSDK\DTOs\Webhooks\ReceiveMessagesAppleMfbIncomingMessages\Post\Attachment;
use \TypedArray\TypedCollection;

final class AttachmentArray extends TypedCollection
{
    protected Attachment $type;
}
