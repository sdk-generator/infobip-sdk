<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RcsSendTemplateRequest;
use \TypedArray\TypedCollection;

final class RcsBulkSendTemplateRequestMessages extends TypedCollection
{
    protected RcsSendTemplateRequest $type;
}
