<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7RinglessVoicemailMessageDestinations;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7RinglessVoicemailMessage extends DTO
{
    #[Discriminator('type', ['AUDIO_ID' => C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7RinglessVoicemailAudioIdContent::class, 'AUDIO_URL' => C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7RinglessVoicemailAudioUrlContent::class, 'TEXT' => C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7RinglessVoicemailTextContent::class]), Required]
    public C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7RinglessVoicemailAudioIdContent|C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7RinglessVoicemailAudioUrlContent|C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7RinglessVoicemailTextContent $content;

    #[Required, Items(min: 1, max: 10000)]
    public C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7RinglessVoicemailMessageDestinations $destinations;

    public string $notifyUrl;

    #[Required, Pattern('\\+?[1-9]\\d{7,14}'), Length(min: 1)]
    public string $sender;
}
