<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\ReceiveInboundWhatsappMessages\Post;

use \InfobipSDK\DTOs\Webhooks\ReceiveInboundWhatsappMessages\Post\Email;
use \TypedArray\TypedCollection;

final class EmailArray extends TypedCollection
{
    protected Email $type;
}
