<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\{
    F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaCopyCodeButtonApiData,
    F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaOneTapButtonApiData
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaAuthenticationTemplateStructureApiDataButtons extends TypedCollection
{
    #[Discriminator('otpType', ['COPY_CODE' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaCopyCodeButtonApiData::class, 'ONE_TAP' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaOneTapButtonApiData::class])]
    protected F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaCopyCodeButtonApiData|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaOneTapButtonApiData $type;
}
