<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\ConferenceFinalState;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class Participant extends DTO
{
    #[Length(max: 128)]
    public string $callId;

    #[Required]
    public CallEndpoint $endpoint;

    public string $joinTime;

    public string $leaveTime;

    public MediaProperties $media;

    #[Discriminator('type', ['ADVISOR' => AdvisorRole::class, 'AUDITOR' => AuditorRole::class, 'DEFAULT' => DefaultRole::class, 'LISTENER' => ListenerRole::class, 'MONITOR' => MonitorRole::class])]
    public AdvisorRole|AuditorRole|DefaultRole|ListenerRole|MonitorRole $role;

    public ConferenceFinalState $state;
}
