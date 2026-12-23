<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class HoldConfigWithQueuesApiModel extends DTO
{
    public FileOrTtsAudioSourceWithRepeatIntervalApiModel $announcementMessage;

    #[ResponseOnly]
    public string $createdAt;

    public bool $default;

    public bool $enabled;

    #[ResponseOnly]
    public string $id;

    #[Required, Length(min: 1, max: 128)]
    public string $name;

    public FileAudioSourceWithDefaultOptionApiModel $onHoldMusic;

    #[Required]
    public Strings $queueIds;

    #[ResponseOnly]
    public string $updatedAt;
}
