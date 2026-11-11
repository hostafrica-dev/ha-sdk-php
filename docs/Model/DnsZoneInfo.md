# # DnsZoneInfo

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**zone_id** | **string** | DNS Manager zone id (or DirectAdmin index id). Required for dns_manager record mutations and delete-zone. Often null on DirectAdmin — use domain_id (+ service_id from hosting_id) instead. | [optional]
**domain_id** | **string** | Domain id. Preferred identity when present; required for DirectAdmin get-zone/record/delete-zone when the row is a registered domain. | [optional]
**domain_name** | **string** | Zone domain name (FQDN). Send as domain_name on manage POSTs. | [optional]
**hosting_id** | **int** | Hosting service id. Pass as service_id on create-zone/delete-zone (and record mutations when needed) when domain_id is null, or to help DirectAdmin routing. | [optional]
**type** | **int** | Zone type: 0&#x3D;OTHER, 1&#x3D;DOMAIN, 2&#x3D;HOSTING, 3&#x3D;ADDON | [optional]
**type_key** | **string** | Zone type key (e.g. other, domain, hosting, addon). Indicates which id fields are populated; does not change URLs. | [optional]
**package_name** | **string** | Product or package name for the zone | [optional]
**has_hosting** | [**\HostAfrica\SDK\Model\DomainHostingLink**](DomainHostingLink.md) |  | [optional]
**has_dns_manager_zone** | **bool** | Whether a DNS Manager zone exists for this domain name |
**backend** | [**\HostAfrica\SDK\Model\DnsBackend**](DnsBackend.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
