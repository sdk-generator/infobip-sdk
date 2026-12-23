<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14ConferenceFinalState;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcParticipant extends DTO
{
    #[Length(max: 128)]
    public string $callId;

    #[Required]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallEndpoint $endpoint;

    public string $joinTime;

    public string $leaveTime;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MediaProperties $media;

    #[Discriminator('type', ['ADVISOR' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AdvisorRole::class, 'AUDITOR' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AuditorRole::class, 'DEFAULT' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DefaultRole::class, 'LISTENER' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ListenerRole::class, 'MONITOR' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MonitorRole::class])]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AdvisorRole|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AuditorRole|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DefaultRole|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ListenerRole|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MonitorRole $role;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14ConferenceFinalState $state;
}
