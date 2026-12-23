<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Numbers;
use \SDKRuntime\Models\DTO;

final class KycWebhookData extends DTO
{
    public string $biometricReference;

    public Numbers $biometricVector;

    public float $faceConfidenceScore;

    public float $faceDistance;

    public bool $faceMatch;

    public MrzWebhookData $mrzData;
}
