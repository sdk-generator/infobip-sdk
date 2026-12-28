<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LineOaMessageArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LineOaRequest extends DTO
{
    #[Required, Length(min: 1)]
    public LineOaMessageArray $messages;

    public LineOaMessageRequestOptions $options;
}
