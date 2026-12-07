# # HostingDatabasesCreateWithUserRequestContent

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**service_id** | **string** | Service ID - must be sent as a string |
**database** | **string** | Database |
**dbuser** | **string** | Dbuser | [optional]
**charset** | **string** | Charset | [optional]
**collation** | **string** | Collation | [optional]
**host_patterns** | **string[]** | Host Patterns | [optional]
**privileges** | **array<string,bool>** | MySQL privilege flags for create-database-with-user. Keys are privilege names; values enable or disable them. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
