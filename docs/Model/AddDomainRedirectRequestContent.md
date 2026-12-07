# # AddDomainRedirectRequestContent

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**domain_id** | **string** | Domain service id - must be sent as a string |
**url** | **string** | Redirect target URL (absolute http(s) URL). Special same-site forms: https://www.&lt;domain&gt;/ (bare→www) and https://&lt;domain&gt;/ (www→bare). |
**type** | **string** | Redirect type: 301, 302, permanent, or temporary |
**address** | **string** | Optional redirector address override (passed through when present) | [optional]
**override** | **bool** | When true, force-replace conflicting @/www A records that do not point at the redirector | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
