# # GetEncryptedPasswordRequestContent

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**service_id** | **string** | Service ID - must be sent as a string |
**public_key** | **string** | PEM-encoded RSA public key only (never the private key). Accepts SPKI (&#x60;-----BEGIN PUBLIC KEY-----&#x60;) or PKCS#1 (&#x60;-----BEGIN RSA PUBLIC KEY-----&#x60;). Must be exactly 4096-bit. Used with RSA-OAEP and SHA-256 to encrypt the password. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
