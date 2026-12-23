<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MmsAdvancedRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class MmsAdvancedRequest extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public MmsAdvancedRequestMessages $messages;
}
