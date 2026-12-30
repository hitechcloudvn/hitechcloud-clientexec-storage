<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Lưu trữ & Sao lưu cho ClientExec: Server plugin ClientExec bán Lưu trữ & Sao lưu của HiTechCloud trên cửa hàng của bạn"></p>

# HiTechCloud Lưu trữ & Sao lưu cho ClientExec

[English](README.md) · **Tiếng Việt**

Server plugin ClientExec `hitechcloudstorage` dành cho đại lý bán vStorage, Cloud Object Storage (S3), Enterprise File Storage, HA-NAS và Cloud Backup của HiTechCloud. Plugin tạo, tạm ngưng, nâng cấp và huỷ dịch vụ trên tài khoản [my.hitechcloud.vn](https://my.hitechcloud.vn) của bạn qua User API công khai. Plugin là một lớp mỏng trên [hitechcloud-clientexec-core](https://github.com/hitechcloudvn/hitechcloud-clientexec-core), đã có sẵn trong zip phát hành.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-clientexec-storage-vi.pptx), [PDF](docs/presentation/hitechcloud-clientexec-storage-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Plugin ClientExec làm được gì: Tạo từ ClientExec; Những gì bán được; Gia hạn bằng thao tác; Trả hoá đơn còn mở; Tạm ngưng minh bạch; Nâng cấp và xoá"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Create → Đặt đơn, lưu mã → Trả bằng số dư → Các kỳ gia hạn"></p>

## Yêu cầu

ClientExec 6.x, PHP 8.1+, tài khoản my.hitechcloud.vn có token cá nhân (`hbuat_…`) và đủ số dư.

## Cài đặt

1. Tải `hitechcloud-clientexec-storage-vX.Y.Z.zip` ở [Releases](https://github.com/hitechcloudvn/hitechcloud-clientexec-storage/releases), giải nén vào `plugins/server/` (được `plugins/server/hitechcloudstorage/`, thư viện trong `vendor/`).
2. Settings → Products → Servers → thêm server dùng plugin **HiTechCloud Storage & Backup**: token, bật OTE sandbox trước, trả bằng số dư. Ở từng sản phẩm, mở phần cài đặt plugin và nhập mã sản phẩm, chu kỳ HiTechCloud. ClientExec không có nhập sản phẩm tự động (không có API tài liệu hoá cho plugin tạo sản phẩm).

## Ánh xạ chức năng

| ClientExec | HiTechCloud User API |
|---|---|
| Cài đặt server | Token API (mã hoá), OTE sandbox có/không, trả bằng số dư; *Test connection* = `GET /details` |
| Cài đặt gói | Mã sản phẩm HiTechCloud, chu kỳ HiTechCloud (1/3/6 tháng, 1/2/3 năm), JSON tuỳ chọn, chế độ tạm ngưng |
| Create | `POST /order/{id}` + `POST /invoice/{id}/credit`; mã dịch vụ gốc được lưu vào *Server Acct Properties* trước, nên trả tiền lỗi không dẫn tới đặt lần hai (nạp tiền rồi dùng *PayUpstreamInvoice*) |
| Suspend / UnSuspend | User API không hỗ trợ: module **báo lỗi**, trừ khi sản phẩm đặt chế độ tạm ngưng "chỉ cục bộ" (dịch vụ gốc vẫn chạy và vẫn tính tiền). |
| Delete | `POST /service/{id}/cancel` `immediate=true` (bỏ qua nếu đã huỷ) |
| Đổi gói (upgrade) | `POST /service/{id}/upgrade` + trả số dư |
| RenewUpstream (thao tác admin) | `POST /service/{id}/renew` + trả số dư. ClientExec không có hook gia hạn cho server plugin, nên chạy thao tác này khi khách gia hạn (hoặc tự động hoá) |
| PayUpstreamInvoice (thao tác admin) | `POST /invoice/{id}/credit` |

## Giới hạn

Thao tác User API không có sẽ **báo lỗi rõ ràng**, không giả thành công. Dịch vụ gốc tính tiền vào tài khoản HiTechCloud của bạn từ lúc tạo.

## Đã kiểm thử

Plugin này **chưa** chạy trong một bản ClientExec thật: ClientExec là phần mềm thương mại và không có giấy phép để thử. Đã kiểm: các lời gọi HiTechCloud mà plugin dùng, chạy trên OTE (27/12/2026, tài khoản sandbox): đặt mua sản phẩm 1589 + trả số dư, xem chi tiết, gia hạn + trả số dư, tạm ngưng theo nhóm, huỷ; phần nối với ClientExec được kiểm bằng kiểm thử đơn vị với ClientExec giả lập và HTTP giả lập, chạy trong CI. Hãy thử trên ClientExec staging với OTE trước.

## Giấy phép

MIT

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.vi.md)
