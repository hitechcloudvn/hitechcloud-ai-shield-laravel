<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud AI Shield cho Laravel"></p>

# Showcase: HiTechCloud AI Shield cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Gửi câu hỏi AI từ Laravel, dữ liệu cá nhân được che trên đường đi.

Tải về: [PowerPoint](hitechcloud-ai-shield-laravel-vi.pptx) · [PDF](hitechcloud-ai-shield-laravel-vi.pdf)

## Từ script rời vào trong ứng dụng

| Trước đây | Với dự án này |
| --- | --- |
| Câu hỏi dựng trong Laravel mang theo dữ liệu khách tới nhà cung cấp mô hình | Client được inject gọi tới AI Shield, dữ liệu được che trước |
| Không biết cấu hình trên máy chủ mới đã đúng chưa | hitechcloud:ai-shield:ping kiểm tra cấu hình và kết nối |
| Kiểm thử gọi API thật hoặc bị bỏ qua | Bind HttpSender của bạn, client chạy không cần mạng |

## Phần Laravel quanh client PHP

<img src="images/features-vi.png" alt="Che và khôi phục; Chat completions; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Bốn bước để có client chạy được

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Những gì được cài

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/ai-shield-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/ai-shield-sdk | Client PHP với 3 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-ai-shield.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Thiết lập

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/ai-shield-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-ai-shield-config

# .env
HITECHCLOUD_AI_SHIELD_KEY=...

php artisan hitechcloud:ai-shield:ping
php artisan hitechcloud:ai-shield:endpoints
```

## Trước khi triển khai

- **Mỗi khoá một nhà cung cấp.** Mỗi khoá gắn với đúng một nhà cung cấp mô hình, chọn khi tạo khoá
- **Giới hạn mặc định.** 60 yêu cầu mỗi phút, 50.000 mỗi tháng và thân yêu cầu tối đa 2 MB
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-ai-shield-laravel-vi.pdf)
