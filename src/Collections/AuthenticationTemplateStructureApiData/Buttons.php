<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\AuthenticationTemplateStructureApiData;

use \InfobipSDK\DTOs\{CopyCodeButtonApiData, OneTapButtonApiData};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Buttons extends TypedCollection
{
    #[Discriminator('otpType', ['COPY_CODE' => CopyCodeButtonApiData::class, 'ONE_TAP' => OneTapButtonApiData::class])]
    protected CopyCodeButtonApiData|OneTapButtonApiData $type;
}
