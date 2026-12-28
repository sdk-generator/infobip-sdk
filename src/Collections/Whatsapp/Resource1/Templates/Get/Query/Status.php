<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Whatsapp\Resource1\Templates\Get\Query;

use \InfobipSDK\Enums\TemplateStatusPushEventChange\Status as TemplateStatusPushEventChangeStatus;
use \TypedArray\TypedCollection;

final class Status extends TypedCollection
{
    protected TemplateStatusPushEventChangeStatus $type;
}
