<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\PushUnificationMessage;

use \InfobipSDK\DTOs\{
    PushDestinationEmail, PushDestinationExternalUserId, PushDestinationMultiple, PushDestinationPhoneNumber,
    PushDestinationRegistration
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Destinations extends TypedCollection
{
    #[Discriminator('type', ['EMAIL' => PushDestinationEmail::class, 'EXTERNAL_USER_ID' => PushDestinationExternalUserId::class, 'MULTIPLE' => PushDestinationMultiple::class, 'PHONE_NUMBER' => PushDestinationPhoneNumber::class, 'REGISTRATION' => PushDestinationRegistration::class])]
    protected PushDestinationEmail|PushDestinationExternalUserId|PushDestinationMultiple|PushDestinationPhoneNumber|PushDestinationRegistration $type;
}
