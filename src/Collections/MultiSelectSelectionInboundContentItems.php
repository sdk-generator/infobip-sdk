<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\FormSelectionItemInboundContent;
use \TypedArray\TypedCollection;

final class MultiSelectSelectionInboundContentItems extends TypedCollection
{
    protected FormSelectionItemInboundContent $type;
}
