# # EditRdnsRecordRequestContent

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**record_id** | **int** | ID of the PTR record to update |
**hostname** | **string** | Updated PTR target hostname |
**ttl** | **int** | Time-to-live in seconds. When omitted, upstream keeps the existing TTL; clamped to [30, 86400] when set | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
