<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N5c2cf40bcaa0da78551dad80ceca0bb519c9f9fe84d6b1fad64401849b63d9acApplicationResponse extends DTO
{
    #[Required]
    public Fc58971973975508c3c8fc4221c7201147a075acf31dce7331f3a874d9fc423dApnsData $apns;

    #[Required]
    public string $applicationCode;

    #[Required]
    public string $applicationId;

    #[Required]
    public string $description;

    #[Required]
    public Fc58971973975508c3c8fc4221c7201147a075acf31dce7331f3a874d9fc423dGcmData $gcm;

    #[Required]
    public string $name;

    #[Required]
    public int $registrationsCount;
}
