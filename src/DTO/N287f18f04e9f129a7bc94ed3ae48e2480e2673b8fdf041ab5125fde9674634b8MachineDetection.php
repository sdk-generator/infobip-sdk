<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Range};
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8MachineDetection extends DTO
{
    #[Range(min: 1, max: 5)]
    public float $detectionTime;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8MessageDetection $messageDetection;

    #[Discriminator('type', ['ASYNC' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8AsyncMachineDetectionMode::class, 'SYNC' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8SyncMachineDetectionMode::class])]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8AsyncMachineDetectionMode|N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8SyncMachineDetectionMode $mode;
}
