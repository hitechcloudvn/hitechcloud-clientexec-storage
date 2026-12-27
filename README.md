# HiTechCloud Storage & Backup for ClientExec

[Tiếng Việt](README.vi.md) · [hitechcloud-clientexec-core](https://github.com/hitechcloudvn/hitechcloud-clientexec-core)

ClientExec server plugin **`hitechcloudstorage`** that resells HiTechCloud Storage & Backup (vStorage, Cloud Object Storage (S3), Enterprise File Storage, HA-NAS, Cloud Backup) from [my.hitechcloud.vn](https://my.hitechcloud.vn) through the public User API.

## Requirements

ClientExec 6.x, PHP 8.1+, a my.hitechcloud.vn account with a personal access token (`hbuat_…`) and enough account credit.

## Install

1. Download `hitechcloud-clientexec-storage-vX.Y.Z.zip` from [Releases](../../releases) and extract it into `plugins/server/` (you get `plugins/server/hitechcloudstorage/` with dependencies in `vendor/`).
2. Settings → Products → Servers → add a server with plugin **HiTechCloud Storage & Backup**: token, OTE sandbox first, pay with credit. In each product, open the plugin settings and set the HiTechCloud product id and cycle. There is no automatic product import for ClientExec (no documented API for plugins to create products).

## Function mapping

| ClientExec | HiTechCloud User API |
|---|---|
| Server settings | API token (encrypted), OTE sandbox yes/no, pay with credit; *Test connection* = `GET /details` |
| Package settings | HiTechCloud product id, HiTechCloud billing cycle (1/3/6 months, 1/2/3 years), config options JSON, suspension mode |
| Create | `POST /order/{id}` + `POST /invoice/{id}/credit`; the upstream id is stored in *Server Acct Properties* first, so a failed payment never leads to a second order (use *PayUpstreamInvoice* after topping up) |
| Suspend / UnSuspend | Not available in the User API: the module **fails** the action unless the product is set to "local only" suspension (the upstream service then keeps running and is billed). |
| Delete | `POST /service/{id}/cancel` `immediate=true` (skipped if already cancelled) |
| Package change (upgrade) | `POST /service/{id}/upgrade` + credit payment |
| RenewUpstream (admin action) | `POST /service/{id}/renew` + credit payment — ClientExec has no renewal hook for server plugins, so run this action when the customer renews (or automate it) |
| PayUpstreamInvoice (admin action) | `POST /invoice/{id}/credit` |

## Limitations (honest)

Operations the User API does not offer **fail with a clear error** instead of pretending to succeed. The upstream service is billed to your HiTechCloud account when it is created.

## Tested

This plugin was **not** run inside a real ClientExec installation: ClientExec is commercial software and no licence was available for testing. What was verified: the HiTechCloud calls it makes, run on OTE (27/12/2026, sandbox account): order of product 1589 + credit payment, details, renewal + credit payment, suspension per group, cancellation; the ClientExec glue is covered by unit tests with ClientExec stubbed and a mock HTTP handler, in CI. Please try it on a staging ClientExec with the OTE sandbox first.

## License

MIT
