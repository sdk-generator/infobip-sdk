<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum AddDomainRequestDkimKeyLength: int
{
    case N1024 = 1024;
    case N2048 = 2048;
}
