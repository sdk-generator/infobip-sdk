<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class TransferStrategyApiModel extends DTO
{
    public FileOrTtsAudioSourceWithRepeatIntervalApiModel $announcementMessage;

    #[ResponseOnly]
    public string $createdAt;

    #[ResponseOnly]
    public string $id;

    public FileAudioSourceWithDefaultOptionApiModel $musicOnHold;

    #[ResponseOnly]
    public string $updatedAt;
}
