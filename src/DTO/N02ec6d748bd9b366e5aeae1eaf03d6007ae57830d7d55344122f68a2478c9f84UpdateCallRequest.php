<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class N02ec6d748bd9b366e5aeae1eaf03d6007ae57830d7d55344122f68a2478c9f84UpdateCallRequest extends DTO
{
    public bool $blind;

    public bool $deaf;

    public bool $muted;

    #[Discriminator('type', ['ADVISOR' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AdvisorRole::class, 'AUDITOR' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AuditorRole::class, 'DEFAULT' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DefaultRole::class, 'LISTENER' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ListenerRole::class, 'MONITOR' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MonitorRole::class])]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AdvisorRole|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AuditorRole|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DefaultRole|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ListenerRole|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MonitorRole $role;
}
