# # VpsVmInfo

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**status** | **string** | VM status (e.g., running, stopped) |
**uptime** | **string** | Uptime in human-readable format | [optional]
**uptime_seconds** | **int** | Uptime in seconds | [optional]
**hostname** | **string** | Hostname of the VM | [optional]
**boot_devices** | **string[]** | Boot devices configuration (e.g., scsi0, scsi1) | [optional]
**vmid** | **string** | Proxmox VM ID |
**node** | **string** | Proxmox node name |
**virtualization** | **string** | Virtualization type (qemu or lxc) |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
