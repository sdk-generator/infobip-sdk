<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushUnificationRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushUnificationRequest extends DTO
{
    #[Required, Items(min: 1)]
    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushUnificationRequestMessages $messages;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushMessageRequestOptions $options;
}
