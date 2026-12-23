<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{AutoResponseAction, BlockAction};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class MoConfigurationOtherActionsDetails extends TypedCollection
{
    #[Discriminator('type', ['AUTORESPONSE' => AutoResponseAction::class, 'BLOCK' => BlockAction::class])]
    protected AutoResponseAction|BlockAction $type;
}
