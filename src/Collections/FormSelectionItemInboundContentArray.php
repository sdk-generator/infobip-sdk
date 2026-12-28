<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FormSelectionItemInboundContent;
use \TypedArray\TypedCollection;

final class FormSelectionItemInboundContentArray extends TypedCollection
{
    protected FormSelectionItemInboundContent $type;
}
