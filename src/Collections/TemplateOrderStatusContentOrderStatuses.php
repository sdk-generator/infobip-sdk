<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TemplateOrderStatusActionContent;
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class TemplateOrderStatusContentOrderStatuses extends TypedCollection
{
    #[Discriminator('type', ['ORDER_STATUS' => TemplateOrderStatusActionContent::class])]
    protected TemplateOrderStatusActionContent $type;
}
