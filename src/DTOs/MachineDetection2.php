<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Range};
use \SDKRuntime\Models\DTO;

final class MachineDetection2 extends DTO
{
    #[Range(min: 1, max: 5)]
    public float $detectionTime;

    public MessageDetection $messageDetection;

    #[Discriminator('type', ['ASYNC' => AsyncMachineDetectionMode::class, 'SYNC' => SyncMachineDetectionMode::class])]
    public AsyncMachineDetectionMode|SyncMachineDetectionMode $mode;
}
