<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Status;
use \TypedArray\TypedCollection;

final class GetAccountWhatsappTemplatesQueryStatus extends TypedCollection
{
    protected Status $type;
}
