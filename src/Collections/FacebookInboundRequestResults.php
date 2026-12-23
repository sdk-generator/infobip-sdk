<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\InboundMessageFacebookInboundContent;
use \TypedArray\TypedCollection;

final class FacebookInboundRequestResults extends TypedCollection
{
    protected InboundMessageFacebookInboundContent $type;
}
