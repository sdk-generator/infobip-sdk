<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class AddNewCallRequest extends DTO
{
    #[Required]
    public ActionCallRequest $callRequest;

    public bool $connectOnEarlyMedia;

    public RingbackGeneration $ringbackGeneration;

    #[Discriminator('type', ['ADVISOR' => AdvisorRole::class, 'AUDITOR' => AuditorRole::class, 'DEFAULT' => DefaultRole::class, 'LISTENER' => ListenerRole::class, 'MONITOR' => MonitorRole::class])]
    public AdvisorRole|AuditorRole|DefaultRole|ListenerRole|MonitorRole $role;
}
