<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RinglessVoicemailMessageDestinations;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class RinglessVoicemailMessage extends DTO
{
    #[Discriminator('type', ['AUDIO_ID' => RinglessVoicemailAudioIdContent::class, 'AUDIO_URL' => RinglessVoicemailAudioUrlContent::class, 'TEXT' => RinglessVoicemailTextContent::class]), Required]
    public RinglessVoicemailAudioIdContent|RinglessVoicemailAudioUrlContent|RinglessVoicemailTextContent $content;

    #[Required, Items(min: 1, max: 10000)]
    public RinglessVoicemailMessageDestinations $destinations;

    public string $notifyUrl;

    #[Required, Pattern('\\+?[1-9]\\d{7,14}'), Length(min: 1)]
    public string $sender;
}
