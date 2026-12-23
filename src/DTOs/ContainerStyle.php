<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ContainerStyle extends DTO
{
    public BlockStyle2 $body;

    public BlockStyle2 $footer;

    public BlockStyle2 $header;

    public BlockStyle2 $hero;
}
