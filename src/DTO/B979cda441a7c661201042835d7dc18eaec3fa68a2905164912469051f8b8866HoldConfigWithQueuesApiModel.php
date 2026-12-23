<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866HoldConfigWithQueuesApiModel extends DTO
{
    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866FileOrTtsAudioSourceWithRepeatIntervalApiModel $announcementMessage;

    #[ResponseOnly]
    public string $createdAt;

    public bool $default;

    public bool $enabled;

    #[ResponseOnly]
    public string $id;

    #[Required, Length(min: 1, max: 128)]
    public string $name;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866FileAudioSourceWithDefaultOptionApiModel $onHoldMusic;

    #[Required]
    public Strings $queueIds;

    #[ResponseOnly]
    public string $updatedAt;
}
