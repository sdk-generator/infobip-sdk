<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Cb1ef9a380a46bb9d49281818dd22b206a7f89260670bd103daadd3abc4386a3QuerySmsResponseMessages;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Cb1ef9a380a46bb9d49281818dd22b206a7f89260670bd103daadd3abc4386a3QuerySmsResponse extends DTO
{
    #[ResponseOnly]
    public string $bulkId;

    #[ResponseOnly]
    public Cb1ef9a380a46bb9d49281818dd22b206a7f89260670bd103daadd3abc4386a3QuerySmsResponseMessages $messages;
}
