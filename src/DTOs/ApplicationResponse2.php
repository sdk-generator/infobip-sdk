<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApplicationResponse2 extends DTO
{
    #[Required]
    public ApnsData $apns;

    #[Required]
    public string $applicationCode;

    #[Required]
    public string $applicationId;

    #[Required]
    public string $description;

    #[Required]
    public GcmData $gcm;

    #[Required]
    public string $name;

    #[Required]
    public int $registrationsCount;
}
