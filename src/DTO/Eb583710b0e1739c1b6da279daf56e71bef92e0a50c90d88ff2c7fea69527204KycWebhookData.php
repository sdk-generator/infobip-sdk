<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Numbers;
use \SDKRuntime\Models\DTO;

final class Eb583710b0e1739c1b6da279daf56e71bef92e0a50c90d88ff2c7fea69527204KycWebhookData extends DTO
{
    public string $biometricReference;

    public Numbers $biometricVector;

    public float $faceConfidenceScore;

    public float $faceDistance;

    public bool $faceMatch;

    public Eb583710b0e1739c1b6da279daf56e71bef92e0a50c90d88ff2c7fea69527204MrzWebhookData $mrzData;
}
