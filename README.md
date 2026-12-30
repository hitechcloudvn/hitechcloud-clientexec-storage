<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Storage & Backup for ClientExec: ClientExec server plugin that sells HiTechCloud Storage & Backup from your own store"></p>

# HiTechCloud Storage & Backup for ClientExec

**English** · [Tiếng Việt](README.vi.md)

ClientExec server plugin `hitechcloudstorage` for resellers of HiTechCloud vStorage, Cloud Object Storage (S3), Enterprise File Storage, HA-NAS and Cloud Backup. It creates, suspends, upgrades and cancels the services on your [my.hitechcloud.vn](https://my.hitechcloud.vn) account through the public User API. It is a thin class on top of [hitechcloud-clientexec-core](https://github.com/hitechcloudvn/hitechcloud-clientexec-core), which the release zip already contains.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-clientexec-storage-en.pptx), [PDF](docs/presentation/hitechcloud-clientexec-storage-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What the ClientExec plugin does: Create from ClientExec; What you can sell; Renewal by action; Pay an open invoice; Explicit suspension; Upgrade and delete"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Create → Order and store ID → Credit payment → Later renewals"></p>

## Requirements

ClientExec 6.x, PHP 8.1+, a my.hitechcloud.vn account with a personal access token (`hbuat_…`) and enough account credit.

## Install

1. Download `hitechcloud-clientexec-storage-vX.Y.Z.zip` from [Releases](https://github.com/hitechcloudvn/hitechcloud-clientexec-storage/releases) and extract it into `plugins/server/` (you get `plugins/server/hitechcloudstorage/` with dependencies in `vendor/`).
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
| RenewUpstream (admin action) | `POST /service/{id}/renew` + credit payment. ClientExec has no renewal hook for server plugins, so run this action when the customer renews (or automate it) |
| PayUpstreamInvoice (admin action) | `POST /invoice/{id}/credit` |

## Limitations

Operations the User API does not offer **fail with a clear error** instead of pretending to succeed. The upstream service is billed to your HiTechCloud account when it is created.

## Tested

This plugin was **not** run inside a real ClientExec installation: ClientExec is commercial software and no licence was available for testing. What was verified: the HiTechCloud calls it makes, run on OTE (27/12/2026, sandbox account): order of product 1589 + credit payment, details, renewal + credit payment, suspension per group, cancellation; the ClientExec glue is covered by unit tests with ClientExec stubbed and a mock HTTP handler, in CI. Please try it on a staging ClientExec with the OTE sandbox first.

## License

MIT

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
