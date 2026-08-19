# # PasswordEncryptionInfo

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**algorithm** | **string** | Asymmetric encryption algorithm. Always \&quot;RSA-OAEP\&quot;. |
**hash** | **string** | OAEP hash / MGF1 hash function. Always \&quot;SHA-256\&quot;. |
**key_size** | **int** | RSA modulus size in bits. Always 4096. |
**encoding** | **string** | Encoding of the password ciphertext field. Always \&quot;base64\&quot; (standard alphabet, not URL-safe). |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
