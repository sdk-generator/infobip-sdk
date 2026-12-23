<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\TemplateOrderStatusActionContent;
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class TemplateOrderStatusContentOrderStatuses extends TypedCollection
{
    #[Discriminator('type', ['ORDER_STATUS' => TemplateOrderStatusActionContent::class])]
    protected TemplateOrderStatusActionContent $type;
}
