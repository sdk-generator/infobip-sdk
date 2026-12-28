<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LineMessageArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineRequest extends DTO
{
    #[Required, Length(min: 1)]
    public LineMessageArray $messages;

    public LineMessageRequestOptions $options;
}
