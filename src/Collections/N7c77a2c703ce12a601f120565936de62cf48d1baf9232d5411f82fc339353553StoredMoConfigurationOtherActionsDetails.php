<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\{
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553AutoResponseAction,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553BlockAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553StoredMoConfigurationOtherActionsDetails extends TypedCollection
{
    #[Discriminator('type', ['AUTORESPONSE' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553AutoResponseAction::class, 'BLOCK' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553BlockAction::class])]
    protected N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553AutoResponseAction|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553BlockAction $type;
}
