# # GetDomainRedirectDetailsData

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**message** | **string** |  |
**domain_id** | **string** | Domain service id | [optional]
**domain** | **string** | Domain name | [optional]
**configured** | **bool** | True when a redirect is configured for this domain | [optional]
**url** | **string** | Redirect target URL when configured | [optional]
**type** | **string** | Redirect type when configured | [optional]
**address** | **string** | Optional redirector address override | [optional]
**mode** | **string** | Redirect mode from upstream: fixed or apex_to_www | [optional]
**preserve_path** | **bool** | When true, the redirector preserves the request path when forwarding | [optional]
**dns** | [**\HostAfrica\SDK\Model\DomainRedirectDnsStatus**](DomainRedirectDnsStatus.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
