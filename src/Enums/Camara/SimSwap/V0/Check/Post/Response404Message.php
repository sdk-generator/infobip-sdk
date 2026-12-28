<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Camara\SimSwap\V0\Check\Post;

enum Response404Message: string
{
    case SIMSwapCanTBeCheckedBecauseThePhoneNumberIsUnknown = 'SIM Swap can\'t be checked because the phone number is unknown';
}
