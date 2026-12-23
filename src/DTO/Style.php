<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class Style extends DTO
{
    public BlockStyle $body;

    public BlockStyle $footer;

    public BlockStyle $header;

    public BlockStyle $hero;
}
