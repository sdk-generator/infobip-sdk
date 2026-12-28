<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\TemplateOrderStatusContent;

use \InfobipSDK\DTOs\TemplateOrderStatusActionContent;
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class OrderStatuses extends TypedCollection
{
    #[Discriminator('type', ['ORDER_STATUS' => TemplateOrderStatusActionContent::class])]
    protected TemplateOrderStatusActionContent $type;
}
