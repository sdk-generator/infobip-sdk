<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Numbers;
use \SDKRuntime\Models\DTO;

final class EnrollmentWebhookData extends DTO
{
    public string $biometricReference;

    public Numbers $biometricVector;
}
