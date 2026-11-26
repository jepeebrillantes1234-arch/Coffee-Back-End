<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeliveryController;
use App\Http\Controllers\Admin\GpsMonitorController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\RefundManagementController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SupportChatController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductOptionController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\HomePromoController;
use App\Http\Controllers\Admin\MembershipController;
use App\Http\Controllers\Admin\MembershipCardDeliveryController;
use App\Http\Controllers\Admin\NotificationHistoryController;
use App\Http\Controllers\Admin\RewardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\StaffShiftController;
use App\Http\Controllers\Auth\WebLoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Admin\SessionManagementController;
use App\Http\Middleware\EnforcePasswordResetRequired;
use Illuminate\Support\Facades\Route;

// Public legal pages used by the customer app and external app listings.
Route::view('/privacy-policy', 'legal.privacy-policy')->name('legal.privacy-policy');
Route::view('/terms-of-service', 'legal.terms-of-service')->name('legal.terms-of-service');
Route::view('/data-deletion', 'legal.data-deletion')->name('legal.data-deletion');

Route::get('/', function () {
    $u = auth()->user();
    if (!$u) return redirect()->route('login');
    return redirect($u->role === 'admin' ? route('admin.dashboard') : '/staff');
});

Route::middleware('guest')->group(function () {
    Route::get('/login',  [WebLoginController::class, 'show'])->name('login');
    Route::post('/login', [WebLoginController::class, 'login'])->middleware('throttle:10,1');
});
Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
Route::post('/forgot-password/send-code', [PasswordResetController::class, 'sendCode'])->middleware('throttle:5,1')->name('password.request.code');
Route::post('/forgot-password/verify-code', [PasswordResetController::class, 'verifyCode'])->middleware('throttle:5,1')->name('password.request.verify');
Route::post('/forgot-password/change-email', [PasswordResetController::class, 'changeEmail'])->name('password.request.change-email');
Route::post('/logout', [WebLoginController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'show'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'update'])->middleware('throttle:5,1')->name('password.reset.update');
Route::get('/password-reset-done', [PasswordResetController::class, 'done'])->name('password.reset.done');

// ================= ADMIN =================
Route::middleware(['auth', EnforcePasswordResetRequired::class, 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('security/sessions/invalidate-all', [SessionManagementController::class, 'invalidateAllWebSessions'])->name('sessions.invalidate-all');
    Route::post('security/logout-all-users', [SessionManagementController::class, 'logoutAllUsers'])->name('sessions.logout-all-users');
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('support', [SupportChatController::class, 'index'])->name('support.index');
    Route::get('support/poll', [SupportChatController::class, 'pollInbox'])->name('support.poll');
    Route::get('support/notifications', [SupportChatController::class, 'notifications'])->name('support.notifications');
    Route::get('notifications', [NotificationHistoryController::class, 'index'])->name('notifications.index');
    Route::get('notifications/unread-count', [NotificationHistoryController::class, 'unreadCount'])->name('notifications.unread-count');
    Route::get('notifications/{notification}', [NotificationHistoryController::class, 'show'])->whereNumber('notification')->name('notifications.show');
    Route::get('support/{conversation}', [SupportChatController::class, 'show'])->name('support.show');
    Route::get('support/{conversation}/poll', [SupportChatController::class, 'pollConversation'])->name('support.conversation-poll');
    Route::post('support/{conversation}/reply', [SupportChatController::class, 'reply'])->name('support.reply');
    Route::post('support/{conversation}/link-order', [SupportChatController::class, 'linkOrder'])->name('support.link-order');
    Route::post('support/{conversation}/refund', [SupportChatController::class, 'refund'])->name('support.refund');
    Route::post('support/{conversation}/close', [SupportChatController::class, 'close'])->name('support.close');
    Route::post('support/{conversation}/status', [SupportChatController::class, 'updateStatus'])->name('support.status');
    Route::delete('support/{conversation}', [SupportChatController::class, 'destroy'])->name('support.destroy');
    Route::get('support/{conversation}/attachments/{message}', [SupportChatController::class, 'attachment'])->name('support.attachment');


    // Menu
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('products',   ProductController::class)->except('show');
    Route::get('products/{product}/options',         [ProductOptionController::class, 'index'])->name('products.options');
    Route::post('products/{product}/options/preset', [ProductOptionController::class, 'preset'])->name('products.options.preset');
    Route::post('products/{product}/groups',         [ProductOptionController::class, 'storeGroup'])->name('products.groups.store');
    Route::delete('groups/{group}',                  [ProductOptionController::class, 'destroyGroup'])->name('groups.destroy');
    Route::post('groups/{group}/options',            [ProductOptionController::class, 'storeOption'])->name('groups.options.store');
    Route::delete('options/{option}',                [ProductOptionController::class, 'destroyOption'])->name('options.destroy');

    // Promos + Settings
    Route::resource('promos', PromoController::class)->except('show');
    Route::get('home-promos', [HomePromoController::class, 'index'])->name('home-promos.index');
    Route::post('home-promos', [HomePromoController::class, 'store'])->name('home-promos.store');
    Route::put('home-promos/best-sellers', [HomePromoController::class, 'bestSellers'])->name('home-promos.best-sellers');
    Route::get('home-promos/{homePromo}/edit', [HomePromoController::class, 'edit'])->name('home-promos.edit');
    Route::put('home-promos/{homePromo}', [HomePromoController::class, 'update'])->name('home-promos.update');
    Route::delete('home-promos/{homePromo}', [HomePromoController::class, 'destroy'])->name('home-promos.destroy');
    Route::get('settings',  [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('settings',  [SettingsController::class, 'update'])->name('settings.update');
    Route::get('shifts', [StaffShiftController::class, 'index'])->name('shifts.index');
    Route::get('shifts/{shift}/report', [StaffShiftController::class, 'report'])->whereNumber('shift')->name('shifts.report');

    // Customers / Staff / Riders
    $roles = ['customer', 'staff', 'rider'];
    Route::get('users/{role}',          [UserController::class, 'index'])->whereIn('role', $roles)->name('users.index');
    Route::get('users/{role}/create',   [UserController::class, 'create'])->whereIn('role', ['staff', 'rider'])->name('users.create');
    Route::post('users/{role}',         [UserController::class, 'store'])->whereIn('role', ['staff', 'rider'])->name('users.store');
    Route::get('users/{user}/edit',     [UserController::class, 'edit'])->whereNumber('user')->name('users.edit');
    Route::put('users/{user}',          [UserController::class, 'update'])->whereNumber('user')->name('users.update');
    Route::post('users/{user}/toggle',  [UserController::class, 'toggle'])->whereNumber('user')->name('users.toggle');
    Route::post('users/{user}/approve', [UserController::class, 'approve'])->whereNumber('user')->name('users.approve');

    // Orders (kasama na ang workflow)
    Route::get('orders',                    [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/cancellations',      [OrderController::class, 'cancellations'])->name('orders.cancellations');
    Route::get('orders/{order}',            [OrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{order}/confirm',   [OrderController::class, 'confirm'])->name('orders.confirm');
    Route::post('orders/{order}/reject',    [OrderController::class, 'reject'])->name('orders.reject');
    Route::post('orders/{order}/preparing', [OrderController::class, 'preparing'])->name('orders.preparing');
    Route::post('orders/{order}/ready',     [OrderController::class, 'ready'])->name('orders.ready');
    Route::post('orders/{order}/assign',    [OrderController::class, 'assign'])->name('orders.assign');
    Route::post('orders/{order}/complete',  [OrderController::class, 'complete'])->name('orders.complete');
    Route::post('orders/{order}/cancel',    [OrderController::class, 'cancel'])->name('orders.cancel');

    // Deliveries, GPS
    Route::get('deliveries',       [DeliveryController::class, 'index'])->name('deliveries.index');
    Route::get('membership-card-deliveries', [MembershipCardDeliveryController::class, 'index'])->name('membership-card-deliveries.index');
    Route::post('deliveries/{delivery}/remit', [DeliveryController::class, 'remit'])->name('deliveries.remit');
    Route::get('gps-monitor',      [GpsMonitorController::class, 'index'])->name('gps.index');
    Route::get('gps-monitor/data', [GpsMonitorController::class, 'data'])->name('gps.data');

    // Membership and reward administration
    Route::get('memberships', [MembershipController::class, 'index'])->name('memberships.index');
    Route::get('memberships/settings', [MembershipController::class, 'settings'])->name('memberships.settings');
    Route::put('memberships/settings', [MembershipController::class, 'updateSettings'])->name('memberships.settings.update');
    Route::get('memberships/{membership}', [MembershipController::class, 'show'])->whereNumber('membership')->name('memberships.show');
    Route::post('memberships/{membership}/toggle', [MembershipController::class, 'toggle'])->whereNumber('membership')->name('memberships.toggle');
    Route::post('memberships/{membership}/card/printed', [MembershipController::class, 'markCardPrinted'])->whereNumber('membership')->name('memberships.card.printed');
    Route::post('memberships/{membership}/card/reprint', [MembershipController::class, 'reprintCard'])->whereNumber('membership')->name('memberships.card.reprint');
    Route::post('redemptions/{redemption}/claim', [MembershipController::class, 'claim'])->whereNumber('redemption')->name('redemptions.claim');
    Route::resource('rewards', RewardController::class)->except('show');
    Route::post('rewards/{reward}/toggle', [RewardController::class, 'toggle'])->name('rewards.toggle');
    // Payments, Reviews
    Route::get('payments',                 [PaymentController::class, 'index'])->name('payments.index');
    Route::get('refunds', [RefundManagementController::class, 'index'])->name('refunds.index');
    Route::get('refunds/{refundRequest}', [RefundManagementController::class, 'show'])->whereNumber('refundRequest')->name('refunds.show');
    Route::post('refunds/{refundRequest}/approve', [RefundManagementController::class, 'approve'])->whereNumber('refundRequest')->name('refunds.approve');
    Route::post('refunds/{refundRequest}/reject', [RefundManagementController::class, 'reject'])->whereNumber('refundRequest')->name('refunds.reject');
    Route::post('refunds/{refundRequest}/process', [RefundManagementController::class, 'process'])->whereNumber('refundRequest')->name('refunds.process');
    Route::post('refunds/{refundRequest}/reconcile', [RefundManagementController::class, 'reconcile'])->whereNumber('refundRequest')->name('refunds.reconcile');
    Route::get('refunds/{refundRequest}/attachments/{index}', [RefundManagementController::class, 'attachment'])->whereNumber('refundRequest')->whereNumber('index')->name('refunds.attachment');
    Route::get('payments/settings', [PaymentController::class, 'settings'])->name('payments.settings');
    Route::put('payments/settings', [PaymentController::class, 'updateSettings'])->name('payments.settings.update');
    Route::post('payments/{order}/paid',   [PaymentController::class, 'markPaid'])->name('payments.paid');
    Route::post('payments/{order}/refund', [PaymentController::class, 'refund'])->name('payments.refund');
    Route::get('reviews',                  [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('reviews/{review}/toggle', [ReviewController::class, 'toggle'])->name('reviews.toggle');
    Route::put('reviews/{review}/reply',   [ReviewController::class, 'reply'])->name('reviews.reply');

    // Reports, Logs
    Route::get('reports/{type}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('activity-logs',  [ActivityLogController::class, 'index'])->name('activity.index');
});
if (is_file(__DIR__ . '/staff.php')) {
    require __DIR__ . '/staff.php';
}
require __DIR__ . '/promos_extra.php';
require __DIR__ . '/banners.php';



