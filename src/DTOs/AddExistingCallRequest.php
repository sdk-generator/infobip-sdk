<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class AddExistingCallRequest extends DTO
{
    public bool $connectOnEarlyMedia;

    public StringMap $customData;

    public RingbackGeneration4 $ringbackGeneration;

    #[Discriminator('type', ['ADVISOR' => AdvisorRole::class, 'AUDITOR' => AuditorRole::class, 'DEFAULT' => DefaultRole::class, 'LISTENER' => ListenerRole::class, 'MONITOR' => MonitorRole::class])]
    public AdvisorRole|AuditorRole|DefaultRole|ListenerRole|MonitorRole $role;
}
