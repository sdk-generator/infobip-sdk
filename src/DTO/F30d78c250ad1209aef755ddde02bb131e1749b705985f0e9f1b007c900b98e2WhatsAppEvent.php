<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppEventDestinations;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppEvent extends DTO
{
    #[Discriminator('type', ['TYPING_INDICATOR' => F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppOutboundEventTypingIndicatorContent::class]), Required]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppOutboundEventTypingIndicatorContent $content;

    #[Required, Items(min: 1, max: 1)]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppEventDestinations $destinations;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppEventOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;
}
