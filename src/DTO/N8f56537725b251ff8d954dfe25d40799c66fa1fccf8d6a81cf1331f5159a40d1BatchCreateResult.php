<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N8f56537725b251ff8d954dfe25d40799c66fa1fccf8d6a81cf1331f5159a40d1BatchCreateResultErrors;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N8f56537725b251ff8d954dfe25d40799c66fa1fccf8d6a81cf1331f5159a40d1BatchCreateResult extends DTO
{
    public N8f56537725b251ff8d954dfe25d40799c66fa1fccf8d6a81cf1331f5159a40d1BatchCreateResultErrors $errors;

    public int $id;

    #[Format('int32')]
    public int $index;

    #[Format('int32')]
    public int $status;
}
