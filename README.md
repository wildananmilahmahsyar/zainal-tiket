<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).



```
website
├─ .editorconfig
├─ app
│  ├─ Auth
│  │  └─ CustomEloquentUserProvider.php
│  ├─ Filament
│  │  ├─ Pages
│  │  │  └─ AnalisisCFA.php
│  │  └─ Resources
│  │     ├─ Bookings
│  │     │  ├─ BookingResource.php
│  │     │  ├─ Pages
│  │     │  │  ├─ CreateBooking.php
│  │     │  │  ├─ EditBooking.php
│  │     │  │  ├─ ListBookings.php
│  │     │  │  └─ ViewBooking.php
│  │     │  ├─ RelationManagers
│  │     │  │  └─ PassengersRelationManager.php
│  │     │  ├─ Schemas
│  │     │  │  ├─ BookingForm.php
│  │     │  │  └─ BookingInfolist.php
│  │     │  └─ Tables
│  │     │     └─ BookingsTable.php
│  │     ├─ HasilPengaduan
│  │     │  ├─ HasilPengaduanResource.php
│  │     │  ├─ Pages
│  │     │  │  ├─ ListHasilPengaduans.php
│  │     │  │  └─ ViewHasilPengaduan.php
│  │     │  ├─ Schemas
│  │     │  │  └─ HasilPengaduanInfolist.php
│  │     │  └─ Tables
│  │     │     └─ HasilPengaduanTable.php
│  │     ├─ Routes
│  │     │  ├─ Pages
│  │     │  │  ├─ CreateRoute.php
│  │     │  │  ├─ EditRoute.php
│  │     │  │  ├─ ListRoutes.php
│  │     │  │  └─ ViewRoute.php
│  │     │  ├─ RouteResource.php
│  │     │  ├─ Schemas
│  │     │  │  ├─ RouteForm.php
│  │     │  │  └─ RouteInfolist.php
│  │     │  └─ Tables
│  │     │     └─ RoutesTable.php
│  │     ├─ Schedules
│  │     │  ├─ Pages
│  │     │  │  ├─ CreateSchedule.php
│  │     │  │  ├─ EditSchedule.php
│  │     │  │  └─ ListSchedules.php
│  │     │  ├─ ScheduleResource.php
│  │     │  ├─ Schemas
│  │     │  │  └─ ScheduleForm.php
│  │     │  └─ Tables
│  │     │     └─ SchedulesTable.php
│  │     ├─ Ships
│  │     │  ├─ Pages
│  │     │  │  ├─ CreateShip.php
│  │     │  │  ├─ EditShip.php
│  │     │  │  └─ ListShips.php
│  │     │  ├─ RelationManagers
│  │     │  │  └─ SchedulesRelationManager.php
│  │     │  ├─ Schemas
│  │     │  │  └─ ShipForm.php
│  │     │  ├─ ShipResource.php
│  │     │  └─ Tables
│  │     │     └─ ShipsTable.php
│  │     ├─ Users
│  │     │  ├─ Pages
│  │     │  │  ├─ CreateUser.php
│  │     │  │  ├─ EditUser.php
│  │     │  │  └─ ListUsers.php
│  │     │  ├─ Schemas
│  │     │  │  └─ UserForm.php
│  │     │  ├─ Tables
│  │     │  │  └─ UsersTable.php
│  │     │  └─ UserResource.php
│  │     └─ VehicleCategories
│  │        ├─ Pages
│  │        │  ├─ CreateVehicleCategory.php
│  │        │  ├─ EditVehicleCategory.php
│  │        │  ├─ ListVehicleCategories.php
│  │        │  └─ ViewVehicleCategory.php
│  │        ├─ Schemas
│  │        │  ├─ VehicleCategoryForm.php
│  │        │  └─ VehicleCategoryInfolist.php
│  │        ├─ Tables
│  │        │  └─ VehicleCategoriesTable.php
│  │        └─ VehicleCategoryResource.php
│  ├─ Http
│  │  ├─ Controllers
│  │  │  ├─ Auth
│  │  │  │  ├─ AuthenticatedSessionController.php
│  │  │  │  ├─ ConfirmablePasswordController.php
│  │  │  │  ├─ EmailVerificationNotificationController.php
│  │  │  │  ├─ EmailVerificationPromptController.php
│  │  │  │  ├─ NewPasswordController.php
│  │  │  │  ├─ PasswordController.php
│  │  │  │  ├─ PasswordResetLinkController.php
│  │  │  │  ├─ RegisteredUserController.php
│  │  │  │  └─ VerifyEmailController.php
│  │  │  ├─ BookingController.php
│  │  │  ├─ Controller.php
│  │  │  ├─ DemoBookingController.php
│  │  │  ├─ ProfileController.php
│  │  │  ├─ SearchController.php
│  │  │  └─ SurveiPengaduanController.php
│  │  ├─ Middleware
│  │  │  └─ CheckRole.php
│  │  └─ Requests
│  │     ├─ Auth
│  │     │  └─ LoginRequest.php
│  │     └─ ProfileUpdateRequest.php
│  ├─ Models
│  │  ├─ Booking.php
│  │  ├─ Passenger.php
│  │  ├─ Route.php
│  │  ├─ Schedule.php
│  │  ├─ ScheduleVehiclePrice.php
│  │  ├─ Ship.php
│  │  ├─ SurveiPengaduan.php
│  │  ├─ TicketScan.php
│  │  ├─ User.php
│  │  └─ VehicleCategory.php
│  ├─ Providers
│  │  ├─ AppServiceProvider.php
│  │  └─ Filament
│  │     └─ AdminPanelProvider.php
│  ├─ Services
│  │  ├─ ConversionFunnelService.php
│  │  ├─ QrCodeService.php
│  │  └─ RsaService.php
│  └─ View
│     └─ Components
│        ├─ AppLayout.php
│        └─ GuestLayout.php
├─ artisan
├─ bootstrap
│  ├─ app.php
│  ├─ cache
│  │  ├─ packages.php
│  │  └─ services.php
│  └─ providers.php
├─ composer.json
├─ composer.lock
├─ config
│  ├─ app.php
│  ├─ auth.php
│  ├─ cache.php
│  ├─ database.php
│  ├─ filesystems.php
│  ├─ logging.php
│  ├─ mail.php
│  ├─ queue.php
│  ├─ services.php
│  └─ session.php
├─ database
│  ├─ database.sqlite
│  ├─ factories
│  │  └─ UserFactory.php
│  ├─ migrations
│  │  ├─ 0001_01_01_000000_create_users_table.php
│  │  ├─ 0001_01_01_000001_create_cache_table.php
│  │  ├─ 0001_01_01_000002_create_jobs_table.php
│  │  ├─ 2026_04_13_050000_create_vehicle_categories_table.php
│  │  ├─ 2026_04_13_065525_create_ships_table.php
│  │  ├─ 2026_04_13_065622_create_routes_table.php
│  │  ├─ 2026_04_13_065645_create_schedules_table.php
│  │  ├─ 2026_04_13_065700_create_bookings_table.php
│  │  ├─ 2026_04_13_065729_create_passengers_table.php
│  │  ├─ 2026_04_13_074440_create_schedule_vehicle_prices_table.php
│  │  ├─ 2026_07_16_000001_modify_users_and_bookings_tables.php
│  │  ├─ 2026_07_16_000002_create_scans_and_vehicle_prices.php
│  │  ├─ 2026_09_03_000001_create_survei_pengaduan_table.php
│  │  ├─ 2026_11_14_000001_update_survei_pengaduan_for_16_questions.php
│  │  ├─ 2026_11_18_230000_add_ship_capabilities_and_executive_prices.php
│  │  └─ 2026_11_19_000001_add_dummy_checkout_to_bookings.php
│  └─ seeders
│     ├─ AdminUserSeeder.php
│     ├─ DatabaseSeeder.php
│     ├─ SurveiPengaduanSeeder.php
│     └─ VehicleCategorySeeder.php
├─ package-lock.json
├─ package.json
├─ phpunit.xml
├─ postcss.config.js
├─ public
│  ├─ .htaccess
│  ├─ css
│  │  └─ filament
│  │     └─ filament
│  │        └─ app.css
│  ├─ favicon.ico
│  ├─ fonts
│  │  └─ filament
│  │     └─ filament
│  │        └─ inter
│  │           ├─ index.css
│  │           ├─ inter-cyrillic-ext-wght-normal-IYF56FF6.woff2
│  │           ├─ inter-cyrillic-wght-normal-JEOLYBOO.woff2
│  │           ├─ inter-greek-ext-wght-normal-EOVOK2B5.woff2
│  │           ├─ inter-greek-wght-normal-IRE366VL.woff2
│  │           ├─ inter-latin-ext-wght-normal-HA22NDSG.woff2
│  │           ├─ inter-latin-wght-normal-NRMW37G5.woff2
│  │           └─ inter-vietnamese-wght-normal-CE5GGD3W.woff2
│  ├─ image
│  │  └─ zainal-logo.png
│  ├─ index.php
│  ├─ js
│  │  └─ filament
│  │     ├─ actions
│  │     │  └─ actions.js
│  │     ├─ filament
│  │     │  ├─ app.js
│  │     │  └─ echo.js
│  │     ├─ forms
│  │     │  └─ components
│  │     │     ├─ checkbox-list.js
│  │     │     ├─ code-editor.js
│  │     │     ├─ color-picker.js
│  │     │     ├─ date-time-picker.js
│  │     │     ├─ file-upload.js
│  │     │     ├─ key-value.js
│  │     │     ├─ markdown-editor.js
│  │     │     ├─ rich-editor.js
│  │     │     ├─ select.js
│  │     │     ├─ slider.js
│  │     │     ├─ tags-input.js
│  │     │     └─ textarea.js
│  │     ├─ notifications
│  │     │  └─ notifications.js
│  │     ├─ schemas
│  │     │  ├─ components
│  │     │  │  ├─ actions.js
│  │     │  │  ├─ tabs.js
│  │     │  │  └─ wizard.js
│  │     │  └─ schemas.js
│  │     ├─ support
│  │     │  └─ support.js
│  │     ├─ tables
│  │     │  ├─ components
│  │     │  │  └─ columns
│  │     │  │     ├─ checkbox.js
│  │     │  │     ├─ select.js
│  │     │  │     ├─ text-input.js
│  │     │  │     └─ toggle.js
│  │     │  └─ tables.js
│  │     └─ widgets
│  │        └─ components
│  │           ├─ chart.js
│  │           └─ stats-overview
│  │              └─ stat
│  │                 └─ chart.js
│  └─ robots.txt
├─ README.md
├─ resources
│  ├─ css
│  │  └─ app.css
│  ├─ js
│  │  ├─ app.js
│  │  └─ bootstrap.js
│  └─ views
│     ├─ auth
│     │  ├─ confirm-password.blade.php
│     │  ├─ forgot-password.blade.php
│     │  ├─ login.blade.php
│     │  ├─ register.blade.php
│     │  ├─ reset-password.blade.php
│     │  └─ verify-email.blade.php
│     ├─ booking-demo
│     │  ├─ detail.blade.php
│     │  ├─ layout.blade.php
│     │  ├─ lookup-show.blade.php
│     │  ├─ lookup.blade.php
│     │  ├─ payment.blade.php
│     │  ├─ print.blade.php
│     │  └─ receipt.blade.php
│     ├─ components
│     │  ├─ application-logo.blade.php
│     │  ├─ auth
│     │  ├─ auth-session-status.blade.php
│     │  ├─ danger-button.blade.php
│     │  ├─ dropdown-link.blade.php
│     │  ├─ dropdown.blade.php
│     │  ├─ frontend
│     │  │  ├─ ⚡booking-page.blade.php
│     │  │  └─ ⚡schedule-list.blade.php
│     │  ├─ input-error.blade.php
│     │  ├─ input-label.blade.php
│     │  ├─ kuesioner-likert-item.blade.php
│     │  ├─ kuesioner-modal.blade.php
│     │  ├─ modal.blade.php
│     │  ├─ nav-link.blade.php
│     │  ├─ primary-button.blade.php
│     │  ├─ responsive-nav-link.blade.php
│     │  ├─ secondary-button.blade.php
│     │  └─ text-input.blade.php
│     ├─ dashboard.blade.php
│     ├─ filament
│     │  └─ pages
│     │     └─ analisis-cfa.blade.php
│     ├─ layouts
│     │  ├─ app.blade.php
│     │  ├─ guest.blade.php
│     │  └─ navigation.blade.php
│     ├─ profile
│     │  ├─ edit.blade.php
│     │  └─ partials
│     │     ├─ delete-user-form.blade.php
│     │     ├─ update-password-form.blade.php
│     │     └─ update-profile-information-form.blade.php
│     ├─ results.blade.php
│     └─ welcome.blade.php
├─ routes
│  ├─ auth.php
│  ├─ console.php
│  └─ web.php
├─ scripts
│  └─ repair_booking_encryption.php
├─ storage
│  ├─ app
│  │  ├─ private
│  │  │  ├─ livewire-tmp
│  │  │  │  └─ 85yo2f2NAefKnvrvyyR2Q0b8bf95EC3CPyafJbyg.jpeg.json
│  │  │  └─ ships-photos
│  │  │     └─ 01KP39WRE51XPZQTYKF7KRFJ0H.jpeg
│  │  └─ public
│  │     ├─ livewire-tmp
│  │     │  └─ RwzVTFgajtF2pMLrtWrCwtHquSPUzClHvtPGVWMe.jpg.json
│  │     └─ ships-photos
│  │        ├─ 01KP3A4MGN1MBY3P9ADFEYYYF1.jpeg
│  │        ├─ 01KP3AA3DYK2W1T2ZZBSERACSJ.jpeg
│  │        ├─ 01KP3AH0A3ERXQ4XZQQ05YDKDA.jpeg
│  │        ├─ 01KP3BB0GJJPDZDY5F4HBK0DEG.jpeg
│  │        ├─ 01KP3DDFKBFRS7ZTFKBKBVAYPV.jpeg
│  │        ├─ 01KP3DKCWMJY6K0TSVSFGPX0D2.jpeg
│  │        ├─ 01KP3DPKM3ZRW194VN3VMFR5NM.jpeg
│  │        ├─ 01KP3DTZT55GPWN6C06FJS7D5D.jpeg
│  │        └─ 01M7QN0Z1PPH7M1ANDB49NPCXH.jpg
│  ├─ framework
│  │  ├─ cache
│  │  │  └─ data
│  │  ├─ sessions
│  │  ├─ testing
│  │  └─ views
│  │     ├─ 0362fe6faa687fad67496a881010ef5a.php
│  │     ├─ 04a6eb6507639bd6ef84be3de56b1569.php
│  │     ├─ 0f69f33e8dc7c2010c5cfa8bb11942ed.php
│  │     ├─ 115795afcb7d0baccd6bfc8f7674f060.php
│  │     ├─ 172c309792759e35fd9d07e8f6acf7d3.php
│  │     ├─ 1c744b164986a751bc122ca54507a72c.php
│  │     ├─ 206eb7446c877266d980037967ff0605.php
│  │     ├─ 26533a789863db5754b683fdd5590733.php
│  │     ├─ 2b8fb56858f6e664838cbc4b64197fe8.php
│  │     ├─ 30765d9ddee25f11a4a7a05f4d2cb3a9.php
│  │     ├─ 3209b51b88552ee9a06450c138147c5a.php
│  │     ├─ 32a633c8ab5c0b85c49daddc32c77242.php
│  │     ├─ 342d9536bd1b63b76042eb2f5f9b107f.php
│  │     ├─ 380afaaf10169695482efdf48ec1861e.php
│  │     ├─ 3df126175bd462c78ecbdb8ee3ec736f.php
│  │     ├─ 3f0bcb3a84c152bffcae119f5032d3d8.php
│  │     ├─ 41adf07acea400a2f8c0afecfe969e1b.php
│  │     ├─ 4715be74ee85af3f27d5e03285101f3e.php
│  │     ├─ 47a2b8f3ef9baea05e0f04b5f58e59e5.php
│  │     ├─ 47bd469a5b55da678d1106297f225f79.php
│  │     ├─ 4943bc92ebba41e8b0e508149542e0ad.blade.php
│  │     ├─ 5648298b5f4354adbde8c1066f855fec.php
│  │     ├─ 5982ee819ed36a69dd8bea35062f98b9.php
│  │     ├─ 5afd5108348d52b32adf8cf3f50b3311.php
│  │     ├─ 5b868a62a129458c3c03596d6887e9b6.php
│  │     ├─ 5d8e43c1a377d1c1b42cd70b78ddae9f.php
│  │     ├─ 5f332f0472444b13289dca097ab798aa.php
│  │     ├─ 643f2bf6869c88c5a68f0623958d1dd3.php
│  │     ├─ 66ea847003b06b2dbf10ea24048fadf7.php
│  │     ├─ 68f47f66e70b2e3ce46d62572c8b8660.blade.php
│  │     ├─ 6b0ad91a3768900354925e42815cbb57.php
│  │     ├─ 74be7699687e99699df41510cd2ef31a.php
│  │     ├─ 7fdedd545eac6c6c4c23130fc986a92e.php
│  │     ├─ 8125b504898dccbb4d10b1810b9f6064.php
│  │     ├─ 8176315cc8922d99538d4b3728d144b9.php
│  │     ├─ 8753ebe116ba2fb8d9a8cfb7a86f651c.php
│  │     ├─ 87fe89de282aa4cfe7ffd72edeecf464.php
│  │     ├─ 8939eeef2358f830ac7593c03fec436d.php
│  │     ├─ 9485447f7d7b8e3804011bbca2dcb3c0.php
│  │     ├─ 973bb658bbbee57c7a6f05d334541d75.php
│  │     ├─ 99b2d05b2f51db6010d1784fec26dd70.php
│  │     ├─ 99e9c066923a6a4f02ad5831230c669c.php
│  │     ├─ 9bb6ddc0e32b6fe2fcfcd882b679952d.php
│  │     ├─ aa5a1d985b784735d1104c96992680c2.php
│  │     ├─ af61b5d0fe407ce2f83258d52a7ca67c.php
│  │     ├─ b1b95bd44767fb315b03e80586226d96.php
│  │     ├─ bfbd5bed6073616463249670f3d91b36.php
│  │     ├─ bff14fd95a78b507010e9d92a52b9ea5.php
│  │     ├─ c8f712f68c01e51a1101199db18308dc.php
│  │     ├─ cb3f982118d53ebaad265a8b4b4e428a.php
│  │     ├─ d3af4eae61deb0661d5f8b4641c80fa9.php
│  │     ├─ d5c34fac09fc7368c881757c9d0912d6.php
│  │     ├─ d7bdbc91bc5266d4bc812bc41fe62873.php
│  │     ├─ dac3b0e5aba5118da91c3d366a71b05d.php
│  │     ├─ ddc2631f49beeac71f8b7d5da0ae93a0.php
│  │     ├─ df0a72b4722af3806aa4ad41aa955468.php
│  │     ├─ e626d5293d765c079bfa3463721a4aef.php
│  │     ├─ eb047fcdca0a0f224f2149267eeec7eb.php
│  │     ├─ ec64fa634e86fe060236913b706d697b.php
│  │     ├─ f04d1033c4268ca78e96bdf752c93bad.php
│  │     ├─ f3554469ee7ec908718afccbd69b07f2.php
│  │     └─ fefbcf5de1da6f757ae085747ca680e0.php
│  └─ logs
├─ tailwind.config.js
├─ tests
│  ├─ Feature
│  │  ├─ Auth
│  │  │  ├─ AuthenticationTest.php
│  │  │  ├─ EmailVerificationTest.php
│  │  │  ├─ PasswordConfirmationTest.php
│  │  │  ├─ PasswordResetTest.php
│  │  │  ├─ PasswordUpdateTest.php
│  │  │  └─ RegistrationTest.php
│  │  ├─ ExampleTest.php
│  │  └─ ProfileTest.php
│  ├─ Pest.php
│  ├─ TestCase.php
│  └─ Unit
│     ├─ ConversionFunnelServiceTest.php
│     └─ ExampleTest.php
├─ vite.config.js
└─ website

```