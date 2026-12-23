<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Status4;
use \TypedArray\TypedCollection;

final class GetAccountWhatsappTemplatesQueryStatus extends TypedCollection
{
    protected Status4 $type;
}
