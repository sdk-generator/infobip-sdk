<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\LineNotificationContainer\BlockStyle;
use \SDKRuntime\Models\DTO;

final class Style extends DTO
{
    public BlockStyle $body;

    public BlockStyle $footer;

    public BlockStyle $header;

    public BlockStyle $hero;
}
