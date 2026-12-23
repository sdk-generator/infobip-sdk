<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RcsSendTemplateRequest;
use \TypedArray\TypedCollection;

final class RcsBulkSendTemplateRequestMessages extends TypedCollection
{
    protected RcsSendTemplateRequest $type;
}
