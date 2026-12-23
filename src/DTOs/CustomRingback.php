<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class CustomRingback extends DTO
{
    #[Discriminator('type', ['FILE' => FileAudioContent::class, 'URL' => UrlAudioContent::class])]
    public FileAudioContent|UrlAudioContent $failedAudio;

    #[Discriminator('type', ['FILE' => FileAudioContent::class, 'URL' => UrlAudioContent::class]), Required]
    public FileAudioContent|UrlAudioContent $ringingAudio;
}
