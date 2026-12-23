<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushUnificationMessageDestinations;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushUnificationMessage extends DTO
{
    #[Discriminator('type', ['IMAGE' => Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushOutboundImageContent::class, 'TEXT' => Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushOutboundTextContent::class]), Required]
    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushOutboundImageContent|Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushOutboundTextContent $content;

    #[Required, Items(min: 1)]
    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushUnificationMessageDestinations $destinations;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushUnificationMessageOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742Webhooks $webhooks;
}
