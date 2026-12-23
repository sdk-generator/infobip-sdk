<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2MergeSuccessResult extends DTO
{
    #[Required]
    public int $id;

    #[Required, Format('int32')]
    public int $index;
}
