<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40AddNewCallRequest extends DTO
{
    #[Required]
    public N08fdb52de63aac13de3ed81c2cf06532bc7e9a861dae97f83fafd7a6d53a779eActionCallRequest $callRequest;

    public bool $connectOnEarlyMedia;

    public N27eaa09c2aeef6932f3271ca5bde4158d33d6ab404b64c38db12c844a2084089RingbackGeneration $ringbackGeneration;

    #[Discriminator('type', ['ADVISOR' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AdvisorRole::class, 'AUDITOR' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AuditorRole::class, 'DEFAULT' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DefaultRole::class, 'LISTENER' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ListenerRole::class, 'MONITOR' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MonitorRole::class])]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AdvisorRole|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AuditorRole|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DefaultRole|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ListenerRole|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MonitorRole $role;
}
