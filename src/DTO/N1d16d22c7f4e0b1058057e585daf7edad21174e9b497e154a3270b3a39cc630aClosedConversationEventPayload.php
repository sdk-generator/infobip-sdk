<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aClosedConversationEventPayloadFormFields,
    N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aClosedConversationEventPayloadTags
};
use \InfobipSDK\Enums\{
    E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ConversationPriority,
    E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ConversationStatus,
    N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aCallDirection
};
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"tags":{"uniqueItems":true}}}')]
final class N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aClosedConversationEventPayload extends DTO
{
    #[Required]
    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aConversationAssignee $assignee;

    #[Required]
    public string $channel;

    #[Required]
    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aCustomer $customer;

    #[Required]
    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aCallDirection $direction;

    #[Required]
    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aConversationForm $form;

    #[Required]
    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aClosedConversationEventPayloadFormFields $formFields;

    #[Required]
    public string $id;

    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aInteractionContext $interaction;

    #[Required]
    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aInvoker $invoker;

    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aLastMessageData $lastMessage;

    #[Required]
    public E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ConversationPriority $priority;

    #[Required]
    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aConversationQueue $queue;

    public float $sentiment;

    public string $shortId;

    #[Required]
    public E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ConversationStatus $status;

    public string $summary;

    #[Required]
    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aClosedConversationEventPayloadTags $tags;

    public string $timestamp;

    public string $topic;
}
