<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Discriminator, Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class MmsConfiguration extends DTO
{
    #[Discriminator('type', ['HTTP_FORWARD' => MmsHttpForwardAction::class, 'NO_ACTION' => MmsNoAction::class, 'PULL' => MmsPullAction::class]), Required]
    public MmsHttpForwardAction|MmsNoAction|MmsPullAction $action;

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
