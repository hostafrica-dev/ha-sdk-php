# # DomainRedirectInfo

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**domain_id** | **string** | Domain service id | [optional]
**domain** | **string** | Domain name | [optional]
**url** | **string** | Redirect target URL | [optional]
**type** | **string** | Redirect type (e.g. 301, 302, permanent, temporary) | [optional]
**address** | **string** | Optional redirector address override | [optional]
**mode** | **string** | Redirect mode from upstream: fixed or apex_to_www. Derived from the target URL on create/update. | [optional]
**preserve_path** | **bool** | When true, the redirector preserves the request path when forwarding | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
