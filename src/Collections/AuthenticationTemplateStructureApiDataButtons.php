<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{CopyCodeButtonApiData, OneTapButtonApiData};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class AuthenticationTemplateStructureApiDataButtons extends TypedCollection
{
    #[Discriminator('otpType', ['COPY_CODE' => CopyCodeButtonApiData::class, 'ONE_TAP' => OneTapButtonApiData::class])]
    protected CopyCodeButtonApiData|OneTapButtonApiData $type;
}
