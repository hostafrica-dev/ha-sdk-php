# # GetDnsZoneDetailsData

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**message** | **string** |  |
**domain_id** | **string** | Domain service id | [optional]
**zone_id** | **string** | DNS zone identifier | [optional]
**zone_exists** | **bool** | True when a DNS zone exists for this domain | [optional]
**management_available** | **bool** | True when DNS management is available for this domain | [optional]
**domain_nameservers** | **string[]** | Configured domain nameservers | [optional]
**ns_changing** | **string** | Nameserver change state (e.g. own, pending) | [optional]
**package_settings** | **mixed** | Package quotas and allowed record types from upstream | [optional]
**records** | [**\HostAfrica\SDK\Model\DnsRecordInfo[]**](DnsRecordInfo.md) | DNS records in the zone | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
