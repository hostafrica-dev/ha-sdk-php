# # AddDnssecRecordRequestContent

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**domain_id** | **string** | Domain service id - must be sent as a string |
**key_tag** | **int** | DNSSEC key tag (0-65535) |
**alg** | **int** | DNSSEC algorithm (1-255) |
**digest_type** | **int** | DNSSEC digest type (1-255) |
**digest** | **string** | Hex digest; spaces are stripped upstream |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
