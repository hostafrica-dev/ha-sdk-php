# # ModifyPrivateNameserverRequestContent

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**domain_id** | **string** | Domain service id - must be sent as a string |
**nameserver** | **string** | Existing child nameserver hostname to modify |
**new_nameserver** | **string** | New hostname; unsupported for some registrars (COZA/COCCA) | [optional]
**old_ip_address** | **string** | Current glue IP when the registrar requires it | [optional]
**new_ip_address** | **string** | New glue IPv4 or IPv6 address | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
