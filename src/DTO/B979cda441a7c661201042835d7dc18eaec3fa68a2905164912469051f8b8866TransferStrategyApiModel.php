<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866TransferStrategyApiModel extends DTO
{
    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866FileOrTtsAudioSourceWithRepeatIntervalApiModel $announcementMessage;

    #[ResponseOnly]
    public string $createdAt;

    #[ResponseOnly]
    public string $id;

    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866FileAudioSourceWithDefaultOptionApiModel $musicOnHold;

    #[ResponseOnly]
    public string $updatedAt;
}
