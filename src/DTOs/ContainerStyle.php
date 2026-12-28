<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\ContainerStyle\BlockStyle;
use \SDKRuntime\Models\DTO;

final class ContainerStyle extends DTO
{
    public BlockStyle $body;

    public BlockStyle $footer;

    public BlockStyle $header;

    public BlockStyle $hero;
}
