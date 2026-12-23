<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Discriminator, Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MmsConfiguration extends DTO
{
    #[Discriminator('type', ['HTTP_FORWARD' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MmsHttpForwardAction::class, 'NO_ACTION' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MmsNoAction::class, 'PULL' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MmsPullAction::class]), Required]
    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MmsHttpForwardAction|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MmsNoAction|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MmsPullAction $action;

    #[Length(min: 0, max: 255)]
    public string $applicationId;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    #[ResponseOnly]
    public string $key;

    #[Length(min: 0, max: 50)]
    public string $keyword;

    #[ResponseOnly]
    public Strings $otherActions;
}
