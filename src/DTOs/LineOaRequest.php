<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LineOaRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class LineOaRequest extends DTO
{
    #[Required, Items(min: 1)]
    public LineOaRequestMessages $messages;

    public LineOaMessageRequestOptions $options;
}
