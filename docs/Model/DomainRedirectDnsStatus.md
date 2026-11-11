# # DomainRedirectDnsStatus

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**zone_missing** | **bool** | True when the domain has no DNS zone yet | [optional]
**has_a_record** | **bool** | True when @ and www A records point at the redirector | [optional]
**override_required** | **bool** | True when conflicting @/www A records require override&#x3D;true on add-redirect | [optional]
**conflicting_records** | [**\HostAfrica\SDK\Model\DomainRedirectConflictingRecord[]**](DomainRedirectConflictingRecord.md) | Conflicting A records that would be replaced when override&#x3D;true | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
