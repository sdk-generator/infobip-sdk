<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\DefaultTemplateStructureApiData;

use \InfobipSDK\DTOs\{
    CatalogButtonApiData, CopyCodeDefaultButtonApiData, FlowButtonApiData, MultiProductButtonApiData,
    OrderDetailsButtonApiData, PhoneNumberButtonApiData, QuickReplyButtonApiData, RequestContactInfoButtonApiData,
    UrlButtonApiData, VoiceCallButtonApiData
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Buttons extends TypedCollection
{
    #[Discriminator('type', ['CATALOG' => CatalogButtonApiData::class, 'COPY_CODE' => CopyCodeDefaultButtonApiData::class, 'FLOW' => FlowButtonApiData::class, 'MULTI_PRODUCT' => MultiProductButtonApiData::class, 'ORDER_DETAILS' => OrderDetailsButtonApiData::class, 'PHONE_NUMBER' => PhoneNumberButtonApiData::class, 'QUICK_REPLY' => QuickReplyButtonApiData::class, 'REQUEST_CONTACT_INFO' => RequestContactInfoButtonApiData::class, 'URL' => UrlButtonApiData::class, 'VOICE_CALL' => VoiceCallButtonApiData::class])]
    protected CatalogButtonApiData|CopyCodeDefaultButtonApiData|FlowButtonApiData|MultiProductButtonApiData|OrderDetailsButtonApiData|PhoneNumberButtonApiData|QuickReplyButtonApiData|RequestContactInfoButtonApiData|UrlButtonApiData|VoiceCallButtonApiData $type;
}
