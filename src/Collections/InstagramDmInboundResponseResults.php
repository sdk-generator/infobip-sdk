<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\InboundMessageInstagramDmInboundContent;
use \TypedArray\TypedCollection;

final class InstagramDmInboundResponseResults extends TypedCollection
{
    protected InboundMessageInstagramDmInboundContent $type;
}
