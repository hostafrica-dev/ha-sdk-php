# # DeleteDnsRecordRequestContent

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**domain_name** | **string** | DNS zone domain name (FQDN); optional for dns_manager when zone_id is provided. Not forwarded on DirectAdmin mutations. | [optional]
**zone_id** | **string** | DNS zone identifier from list-dns-zones or get-dns-zone-details; required for dns_manager / legacy callers | [optional]
**domain_id** | **string** | WHMCS domain id from list-dns-zones; required when backend is directadmin | [optional]
**service_id** | **int** | WHMCS hosting service id — pass list-dns-zones hosting_id. Use when domain_id is null (hosting-only). Not forwarded on DirectAdmin record mutations. | [optional]
**backend** | [**\HostAfrica\SDK\Model\DnsBackend**](DnsBackend.md) |  | [optional]
**record** | [**\HostAfrica\SDK\Model\DnsRecordMutationRecord**](DnsRecordMutationRecord.md) |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
