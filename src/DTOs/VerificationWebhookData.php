<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class VerificationWebhookData extends DTO
{
    public float $faceConfidenceScore;

    public float $faceDistance;

    public bool $faceMatch;
}
