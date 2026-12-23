<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Camara\KycMatch\V03\MatchModel\Post;

enum Response404Message: string
{
    case ThePhoneNumberProvidedIsNotAssociatedWithACustomerAccount = 'The phone number provided is not associated with a customer account';
}
