# # AddDomainRedirectData

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**message** | **string** |  |
**domain** | **string** | Domain name when returned by upstream | [optional]
**url** | **string** | Redirect target URL when returned by upstream | [optional]
**type** | **string** | Redirect type when returned by upstream (e.g. 301, 302) | [optional]
**mode** | **string** | Redirect mode from upstream: fixed or apex_to_www | [optional]
**preserve_path** | **bool** | When true, the redirector preserves the request path when forwarding | [optional]
**dns** | [**\HostAfrica\SDK\Model\DomainRedirectDnsStatus**](DomainRedirectDnsStatus.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
