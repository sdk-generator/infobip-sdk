<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class GoToModel extends DTO
{
    #[Required, Format('int32')]
    public int $goTo;

    public GoToOptions $options;
}
