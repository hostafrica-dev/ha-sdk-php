# # DnsZoneInfo

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**zone_id** | **string** | DNS zone identifier | [optional]
**domain_id** | **string** | Domain service id when the zone is tied to a domain | [optional]
**domain_name** | **string** | Zone domain name (FQDN) | [optional]
**hosting_id** | **int** | Linked hosting service id; omitted when no hosting is linked | [optional]
**type** | **int** | Zone type: 0&#x3D;OTHER, 1&#x3D;DOMAIN, 2&#x3D;HOSTING, 3&#x3D;ADDON | [optional]
**type_key** | **string** | Zone type key (e.g. other, domain, hosting, addon) | [optional]
**package_name** | **string** | Product or package name for the zone | [optional]
**has_hosting** | [**\HostAfrica\SDK\Model\DomainHostingLink**](DomainHostingLink.md) |  | [optional]
**has_dns_manager_zone** | **bool** | Whether a DNS Manager zone exists for this domain name |
**backend** | [**\HostAfrica\SDK\Model\DnsBackend**](DnsBackend.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
