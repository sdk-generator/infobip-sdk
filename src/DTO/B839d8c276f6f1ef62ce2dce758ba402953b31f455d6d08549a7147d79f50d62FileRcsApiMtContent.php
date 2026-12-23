<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62FreeFormRcsApiMtContentType;
use \SDKRuntime\Models\DTO;

final class B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62FileRcsApiMtContent extends DTO
{
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62FreeFormRcsApiMtContentType $type;

    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62Resource $file;

    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62Resource $thumbnail;
}
