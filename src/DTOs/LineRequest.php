<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LineRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class LineRequest extends DTO
{
    #[Required, Items(min: 1)]
    public LineRequestMessages $messages;

    public LineMessageRequestOptions $options;
}
