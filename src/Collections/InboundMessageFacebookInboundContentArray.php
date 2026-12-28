<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\InboundMessageFacebookInboundContent;
use \TypedArray\TypedCollection;

final class InboundMessageFacebookInboundContentArray extends TypedCollection
{
    protected InboundMessageFacebookInboundContent $type;
}
