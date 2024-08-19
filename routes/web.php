<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\BankListController;
use App\Http\Controllers\Admin\GalleryPhotoController;
use App\Http\Controllers\Admin\LandingPageSettingController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\Post\CategoryController;
use App\Http\Controllers\Admin\Post\PostController;
use App\Http\Controllers\Admin\Report\UploadReportController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\User\PermissionController;
use App\Http\Controllers\Admin\User\RoleController;
use App\Http\Controllers\Admin\User\UserController;
use App\Http\Controllers\Admin\Zakat\ZakatPaymentController;
use App\Http\Controllers\Admin\Zakat\ZakatTypeController;
use App\Http\Controllers\Api\CategoryController as ApiCategoryController;
use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\BayarZakatController;
use App\Http\Controllers\CalculatorZakatController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController as FrontEndPageController;
use App\Http\Controllers\PostController as FrontEndPostController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

/*
List routing authentication
Middleware: guest
*/
Route::middleware(['guest'])->group(function () {
    Route::get('/zup3r4dm/login', [LoginController::class, 'index'])->name('auth.login.view');
    Route::post('/zup3r4dm/login', [LoginController::class, 'login'])->name('auth.login.submit');

});

/*
List routing dashboard admin
Middleware: auth, isAdmin
*/
Route::prefix('zup3r4dm')->middleware(['auth'])->group(function () {
    // Routing untuk logout
    Route::post('/logout', [LogoutController::class, 'logout'])->name('auth.logout.submit');
    // Routing untuk menampilkan halaman utama dashboard admin
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard.view');
    // Routing untuk manajemen pengguna
    Route::prefix('manajemen-pengguna')->group(function () {
        // Routing untuk data pengguna
        Route::prefix('pengguna')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('admin.user.view');
            Route::get('/create', [UserController::class, 'create'])->name('admin.user.create');
            Route::post('/store', [UserController::class, 'store'])->name('admin.user.store');
            Route::get('/{id}/edit', [UserController::class, 'edit'])->name('admin.user.edit');
            Route::put('/{id}/update', [UserController::class, 'update'])->name('admin.user.update');
            Route::delete('/{id}/destroy', [UserController::class, 'destroy'])->name('admin.user.destroy');
        });
        // Routing untuk data role
        Route::prefix('role')->group(function () {
            Route::get('/', [RoleController::class, 'index'])->name('admin.role.view');
            Route::get('/create', [RoleController::class, 'create'])->name('admin.role.create');
            Route::post('/store', [RoleController::class, 'store'])->name('admin.role.store');
            Route::get('/{id}/edit', [RoleController::class, 'edit'])->name('admin.role.edit');
            Route::put('/{id}/update', [RoleController::class, 'update'])->name('admin.role.update');
            Route::delete('/{id}/destroy', [RoleController::class, 'destroy'])->name('admin.role.destroy');
        });
        // Routing untuk data permission
        // Route::prefix('permission')->group(function () {
        //     Route::get('/', [PermissionController::class, 'index'])->name('admin.permission.view');
        //     Route::get('/create', [PermissionController::class, 'create'])->name('admin.permission.create');
        //     Route::get('/store', [PermissionController::class, 'store'])->name('admin.permission.store');
        //     Route::get('/{id}/edit', [PermissionController::class, 'edit'])->name('admin.permission.edit');
        //     Route::get('/{id}/update', [PermissionController::class, 'update'])->name('admin.permission.update');
        //     Route::get('/{id}/destroy', [PermissionController::class, 'destroy'])->name('admin.permission.destroy');
        // });
    });

    // Routing untuk data kategori post
    Route::prefix('kategori-artikel')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('admin.category.view');
        Route::get('/create', [CategoryController::class, 'create'])->name('admin.category.create');
        Route::post('/store', [CategoryController::class, 'store'])->name('admin.category.store');
        Route::get('/{id}/edit', [CategoryController::class, 'edit'])->name('admin.category.edit');
        Route::put('/{id}/update', [CategoryController::class, 'update'])->name('admin.category.update');
        Route::delete('/{id}/destroy', [CategoryController::class, 'destroy'])->name('admin.category.destroy');
    });

    // Routing untuk data post
    Route::prefix('artikel')->group(function () {
        Route::get('/', [PostController::class, 'index'])->name('admin.post.view');
        Route::get('/create', [PostController::class, 'create'])->name('admin.post.create');
        Route::post('/store', [PostController::class, 'store'])->name('admin.post.store');
        Route::get('/{id}/edit', [PostController::class, 'edit'])->name('admin.post.edit');
        Route::put('/{id}/update', [PostController::class, 'update'])->name('admin.post.update');
        Route::delete('/{id}/destroy', [PostController::class, 'destroy'])->name('admin.post.destroy');
        Route::delete('/{id}/thumbnail', [PostController::class, 'deleteThumbnail'])->name('admin.post.delete_thumbnail');
    });

    // Routing untuk data page
    Route::prefix('halaman')->group(function () {
        Route::get('/', [PageController::class, 'index'])->name('admin.page.view');
        Route::get('/create', [PageController::class, 'create'])->name('admin.page.create');
        Route::post('/store', [PageController::class, 'store'])->name('admin.page.store');
        Route::get('/{id}/edit', [PageController::class, 'edit'])->name('admin.page.edit');
        Route::put('/{id}/update', [PageController::class, 'update'])->name('admin.page.update');
        Route::delete('/{id}/destroy', [PageController::class, 'destroy'])->name('admin.page.destroy');
        Route::delete('/{id}/thumbnail', [PageController::class, 'deleteThumbnail'])->name('admin.page.delete_thumbnail');
    });

    // Routing untuk data gallery
    Route::prefix('album')->group(function () {
        Route::get('/', [GalleryPhotoController::class, 'index'])->name('admin.album.view');
        Route::get('/create', [GalleryPhotoController::class, 'create'])->name('admin.album.create');
        Route::post('/store', [GalleryPhotoController::class, 'store'])->name('admin.album.store');
        Route::get('/{id}/edit', [GalleryPhotoController::class, 'edit'])->name('admin.album.edit');
        Route::put('/{id}/update', [GalleryPhotoController::class, 'update'])->name('admin.album.update');
        Route::delete('/{id}/destroy', [GalleryPhotoController::class, 'destroy'])->name('admin.album.destroy');
        Route::delete('/{id}/image', [GalleryPhotoController::class, 'deleteImage'])->name('admin.album.delete_image');
    });

    // Routing untuk data menu
    Route::prefix('menu')->group(function () {
        Route::get('/', [MenuController::class, 'index'])->name('admin.menu.view');
        Route::get('/create', [MenuController::class, 'create'])->name('admin.menu.create');
        Route::post('/store', [MenuController::class, 'store'])->name('admin.menu.store');
        Route::get('/{id}/edit', [MenuController::class, 'edit'])->name('admin.menu.edit');
        Route::put('/{id}/update', [MenuController::class, 'update'])->name('admin.menu.update');
        Route::delete('/{id}/destroy', [MenuController::class, 'destroy'])->name('admin.menu.destroy');
    });

    // Routing untuk data jenis zakat
    Route::prefix('jenis-zakat')->group(function () {
        Route::get('/', [ZakatTypeController::class, 'index'])->name('admin.zakat_type.view');
        Route::get('/create', [ZakatTypeController::class, 'create'])->name('admin.zakat_type.create');
        Route::post('/store', [ZakatTypeController::class, 'store'])->name('admin.zakat_type.store');
        Route::get('/{id}/edit', [ZakatTypeController::class, 'edit'])->name('admin.zakat_type.edit');
        Route::put('/{id}/update', [ZakatTypeController::class, 'update'])->name('admin.zakat_type.update');
        Route::delete('/{id}/destroy', [ZakatTypeController::class, 'destroy'])->name('admin.zakat_type.destroy');
    });

    // Routing untuk data list bank
    Route::prefix('list-bank')->group(function () {
        Route::get('/', [BankListController::class, 'index'])->name('admin.bank_list.view');
        Route::get('/create', [BankListController::class, 'create'])->name('admin.bank_list.create');
        Route::post('/store', [BankListController::class, 'store'])->name('admin.bank_list.store');
        Route::get('/{id}/edit', [BankListController::class, 'edit'])->name('admin.bank_list.edit');
        Route::put('/{id}/update', [BankListController::class, 'update'])->name('admin.bank_list.update');
        Route::delete('/{id}/destroy', [BankListController::class, 'destroy'])->name('admin.bank_list.destroy');
    });

    // Routing untuk konfirmasi pembayaran zakat
    Route::prefix('pembayaran-zakat')->group(function () {
        Route::get('/', [ZakatPaymentController::class, 'index'])->name('admin.zakat_payment.view');
        Route::get('/{id}/edit', [ZakatPaymentController::class, 'edit'])->name('admin.zakat_payment.edit');
        Route::put('/{id}/confirm', [ZakatPaymentController::class, 'confirm'])->name('admin.zakat_payment.confirm');
        Route::put('/{id}/cancel', [ZakatPaymentController::class, 'cancel'])->name('admin.zakat_payment.cancel');
        Route::delete('/{id}/destroy', [ZakatPaymentController::class, 'destroy'])->name('admin.zakat_payment.destroy');
    });

    // Routing untuk upload laporan
    Route::prefix('report')->group(function () {
        Route::get('/', [UploadReportController::class, 'index'])->name('admin.report.view');
        Route::get('/create', [UploadReportController::class, 'create'])->name('admin.report.create');
        Route::post('/store', [UploadReportController::class, 'store'])->name('admin.report.store');
        Route::get('/{id}/edit', [UploadReportController::class, 'edit'])->name('admin.report.edit');
        Route::put('/{id}/update', [UploadReportController::class, 'update'])->name('admin.report.update');
        Route::delete('/{id}/destroy', [UploadReportController::class, 'destroy'])->name('admin.report.destroy');
    });

    // Routing untuk data setting landing page
    Route::prefix('landingpage')->group(function () {
        Route::get('/setting', [LandingPageSettingController::class, 'edit'])->name('admin.landingpage.edit');
        Route::post('/store', [LandingPageSettingController::class, 'store'])->name('admin.landingpage.store');
    });

    // Routing untuk data setting social link
    Route::prefix('social-link')->group(function () {
        Route::get('/setting', [SocialLinkController::class, 'edit'])->name('admin.sociallink.edit');
        Route::post('/store', [SocialLinkController::class, 'store'])->name('admin.sociallink.store');
        Route::delete('/{id}/destroy', [SocialLinkController::class, 'destroy'])->name('admin.sociallink.destroy');
    });

    // Routing untuk ajax
    Route::prefix('api')->group(function () {
        Route::get('/categories', [ApiCategoryController::class, 'index'])->name('api.category.index');
        Route::get('/tags', [TagController::class, 'index'])->name('api.tag.index');
        Route::post('/posts', [PostController::class, 'generateSlug'])->name('api.post.generate_slug');
    });
});

/*
List routing Public
Middleware: guest
*/
Route::get('/', [HomeController::class, 'index'])->name('web.home');
Route::get('/kalkulator-zakat', [CalculatorZakatController::class, 'index'])->name('calculator.index');
Route::get('/laporan', [ReportController::class, 'index'])->name('report.index');
Route::get('/bayar-zakat', [BayarZakatController::class, 'index'])->name('zakat_payment.index');
Route::post('/bayar-zakat', [BayarZakatController::class, 'store'])->name('zakat_payment.store');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/galeri/{albumId}', [GalleryController::class, 'show'])->name('gallery.show');
Route::get('/berita', [FrontEndPostController::class, 'index'])->name('post.index');
Route::get('/berita/kategori/{categorySlug}', [FrontEndPostController::class, 'showByCategory'])->name('post.show_category');
Route::get('/{slug}', [FrontEndPageController::class, 'show'])->name('page.show');
Route::get('/berita/{slug}', [FrontEndPostController::class, 'show'])->name('post.show');