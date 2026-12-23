<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{V1PhoneNumberButtonApiData, V1QuickReplyButtonApiData, V1UrlButtonApiData};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class V1TemplateStructureApiDataButtons extends TypedCollection
{
    #[Discriminator('type', ['PHONE_NUMBER' => V1PhoneNumberButtonApiData::class, 'QUICK_REPLY' => V1QuickReplyButtonApiData::class, 'URL' => V1UrlButtonApiData::class])]
    protected V1PhoneNumberButtonApiData|V1QuickReplyButtonApiData|V1UrlButtonApiData $type;
}
