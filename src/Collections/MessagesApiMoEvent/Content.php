<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\MessagesApiMoEvent;

use \InfobipSDK\DTOs\{
    MessagesApiMoEventAudioContent, MessagesApiMoEventAuthenticationResponseContent,
    MessagesApiMoEventButtonReplyContent, MessagesApiMoEventDocumentContent, MessagesApiMoEventFileContent,
    MessagesApiMoEventFlowResponseContent, MessagesApiMoEventFormContent, MessagesApiMoEventImageContent,
    MessagesApiMoEventListReplyContent, MessagesApiMoEventLocationContent, MessagesApiMoEventPaymentResponseContent,
    MessagesApiMoEventReactionContent, MessagesApiMoEventSubjectContent, MessagesApiMoEventTextContent,
    MessagesApiMoEventUrlContent, MessagesApiMoEventVideoContent
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Content extends TypedCollection
{
    #[Discriminator('type', ['AUDIO' => MessagesApiMoEventAudioContent::class, 'AUTHENTICATION_RESPONSE' => MessagesApiMoEventAuthenticationResponseContent::class, 'BUTTON_REPLY' => MessagesApiMoEventButtonReplyContent::class, 'DOCUMENT' => MessagesApiMoEventDocumentContent::class, 'FILE' => MessagesApiMoEventFileContent::class, 'FLOW_RESPONSE' => MessagesApiMoEventFlowResponseContent::class, 'FORM_RESPONSE' => MessagesApiMoEventFormContent::class, 'IMAGE' => MessagesApiMoEventImageContent::class, 'LIST_REPLY' => MessagesApiMoEventListReplyContent::class, 'LOCATION' => MessagesApiMoEventLocationContent::class, 'PAYMENT_RESPONSE' => MessagesApiMoEventPaymentResponseContent::class, 'REACTION' => MessagesApiMoEventReactionContent::class, 'SUBJECT' => MessagesApiMoEventSubjectContent::class, 'TEXT' => MessagesApiMoEventTextContent::class, 'URL' => MessagesApiMoEventUrlContent::class, 'VIDEO' => MessagesApiMoEventVideoContent::class])]
    protected MessagesApiMoEventAudioContent|MessagesApiMoEventAuthenticationResponseContent|MessagesApiMoEventButtonReplyContent|MessagesApiMoEventDocumentContent|MessagesApiMoEventFileContent|MessagesApiMoEventFlowResponseContent|MessagesApiMoEventFormContent|MessagesApiMoEventImageContent|MessagesApiMoEventListReplyContent|MessagesApiMoEventLocationContent|MessagesApiMoEventPaymentResponseContent|MessagesApiMoEventReactionContent|MessagesApiMoEventSubjectContent|MessagesApiMoEventTextContent|MessagesApiMoEventUrlContent|MessagesApiMoEventVideoContent $type;
}
