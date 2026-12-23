<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77ConsentEvent;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77MessengerConsentUpdateResult extends DTO
{
    #[Required]
    public string $channel;

    #[Required]
    public Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77MessengerConsentChannelData $channelData;

    #[Required]
    public string $createdAt;

    #[Required]
    public Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77ConsentEvent $event;

    #[Required]
    public string $from;

    #[Required]
    public string $sender;
}
