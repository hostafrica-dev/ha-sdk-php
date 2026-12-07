# # DomainRedirectDnsStatus

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**zone_missing** | **bool** | True when the domain has no DNS zone yet | [optional]
**zone_exists** | **bool** | Passed through when upstream sends it. On get-redirect-details it is the complement of zone_missing. Omitted from add-redirect, which returns preflight fields only. | [optional]
**has_a_record** | **bool** | True when the names this redirect serves already point at the redirector. A fixed URL checks @ and www. A bare-to-www redirect (apex_to_www) checks @ only. A www-to-bare redirect checks www only. | [optional]
**override_required** | **bool** | True when conflicting @/www A records require override&#x3D;true on add-redirect | [optional]
**uses_our_nameservers** | **bool** | Advisory: true when the domain is delegated to HostAfrica nameservers | [optional]
**https_ready** | **bool** | True when authoritative DNS for the redirect names is ready for HTTPS. Omitted when no redirect is configured or upstream did not run preflight. | [optional]
**preflight_code** | **string** | Preflight failure code when https_ready is false (e.g. dns_ns_unreachable). Omitted when ready or not applicable. | [optional]
**preflight_name** | **string** | Hostname that failed preflight. Omitted when none failed. | [optional]
**conflicting_records** | [**\HostAfrica\SDK\Model\DomainRedirectConflictingRecord[]**](DomainRedirectConflictingRecord.md) | Conflicting A records that would be replaced when override&#x3D;true. Omitted when there are none. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
