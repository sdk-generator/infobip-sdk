<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ComponentStyle extends DTO
{
    public BlockComponentStyle $body;

    public BlockComponentStyle $footer;

    public BlockComponentStyle $header;

    public BlockComponentStyle $hero;
}
