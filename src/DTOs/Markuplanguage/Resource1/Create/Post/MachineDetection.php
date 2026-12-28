<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Markuplanguage\Resource1\Create\Post;

use \InfobipSDK\DTOs\{AsyncMachineDetectionMode, MessageDetection, SyncMachineDetectionMode};
use \SDKRuntime\Attributes\{Discriminator, Range};
use \SDKRuntime\Models\DTO;

final class MachineDetection extends DTO
{
    #[Range(min: 1, max: 5)]
    public float $detectionTime;

    public MessageDetection $messageDetection;

    #[Discriminator('type', ['ASYNC' => AsyncMachineDetectionMode::class, 'SYNC' => SyncMachineDetectionMode::class])]
    public AsyncMachineDetectionMode|SyncMachineDetectionMode $mode;
}
