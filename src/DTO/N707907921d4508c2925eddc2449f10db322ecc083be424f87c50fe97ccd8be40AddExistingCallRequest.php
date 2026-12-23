<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40AddExistingCallRequest extends DTO
{
    public bool $connectOnEarlyMedia;

    public StringMap $customData;

    public Efc1265916a727aef4eb46ff2e01c3e0ad0c1ad70cf38d568ed99c04a9a73fa0RingbackGeneration $ringbackGeneration;

    #[Discriminator('type', ['ADVISOR' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AdvisorRole::class, 'AUDITOR' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AuditorRole::class, 'DEFAULT' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DefaultRole::class, 'LISTENER' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ListenerRole::class, 'MONITOR' => N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MonitorRole::class])]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AdvisorRole|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AuditorRole|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DefaultRole|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ListenerRole|N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MonitorRole $role;
}
