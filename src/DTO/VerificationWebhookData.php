<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class VerificationWebhookData extends DTO
{
    public float $faceConfidenceScore;

    public float $faceDistance;

    public bool $faceMatch;
}
