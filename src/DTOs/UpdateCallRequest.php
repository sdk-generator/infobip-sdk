<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class UpdateCallRequest extends DTO
{
    public bool $blind;

    public bool $deaf;

    public bool $muted;

    #[Discriminator('type', ['ADVISOR' => AdvisorRole::class, 'AUDITOR' => AuditorRole::class, 'DEFAULT' => DefaultRole::class, 'LISTENER' => ListenerRole::class, 'MONITOR' => MonitorRole::class])]
    public AdvisorRole|AuditorRole|DefaultRole|ListenerRole|MonitorRole $role;
}
