<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0CustomBadRequestResponse extends DTO
{
    #[Required]
    public string $detail;

    #[Required]
    public string $instance;

    #[Required, Format('int32')]
    public int $status;

    #[Required]
    public string $title;

    #[Required]
    public string $type;
}
