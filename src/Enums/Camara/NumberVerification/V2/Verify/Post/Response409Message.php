<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Camara\NumberVerification\V2\Verify\Post;

enum Response409Message: string
{
    case AnotherRequestIsCreatedForTheSameMSISDN = 'Another request is created for the same MSISDN';
}
