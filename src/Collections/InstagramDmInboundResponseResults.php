<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\InboundMessageInstagramDmInboundContent;
use \TypedArray\TypedCollection;

final class InstagramDmInboundResponseResults extends TypedCollection
{
    protected InboundMessageInstagramDmInboundContent $type;
}
