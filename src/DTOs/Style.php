<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Line\Resource1\Messages\Post\BlockStyle;
use \SDKRuntime\Models\DTO;

final class Style extends DTO
{
    public BlockStyle $body;

    public BlockStyle $footer;

    public BlockStyle $header;

    public BlockStyle $hero;
}
