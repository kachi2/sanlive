<?php

use App\Http\Controllers\Users\PageController;
use App\Http\Controllers\Users\AddressController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Users\HomeController;
use App\Http\Controllers\Users\ProductDetailsController;
use App\Http\Controllers\Users\CartsController;
use App\Http\Controllers\Users\CheckoutController;
use App\Http\Controllers\Users\PaymentController;
use App\Http\Controllers\Users\PrescriptionController;
use App\Http\Controllers\Users\SearchController; 
use App\Http\Controllers\SiteMapController;
use App\Http\Controllers\Users\BlogController;
use App\Http\Controllers\Users\FaqController;
use App\Http\Controllers\Users\UserController;
use App\Models\Product;
use Vinkla\Hashids\Facades\Hashids;

Route::get('/',  [HomeController::class, '__invoke'])->name('users.index');
Route::get('/dashboard',  [HomeController::class, '__invoke'])->name('index');

// 301 redirects for renamed product slugs (old => new) — must stay above /products/{slug}
$renamedProducts = [
    'vaxigrip-tetra-vaccine' => 'influenza-vaccine',
];
foreach ($renamedProducts as $old => $new) {
    Route::permanentRedirect("/products/{$old}", "/products/{$new}");
}

Route::get('/products/{hashid}/{slug}', [ProductDetailsController::class, 'redirectOldUrl']);
Route::get('/products/{slug}', [ProductDetailsController::class, 'Show'])->name('users.products');

Route::controller(CartsController::class)->group( function(){
Route::post('/cart/{id}',  'add')->name('carts.add');
Route::get('/carts/index/',  'Index')->name('carts.index');
Route::get('/delete/{id}',  'destroy')->name('carts.delete');
Route::post('updatecart', 'update')->name('carts.update');
Route::get('shop', 'update')->name('shops.index');
});

Route::controller(CheckoutController::class)->group(function(){
Route::get('/checkout/{cart?}', 'Index')->name('checkout.index');
Route::post('/checkout/shippinginformation', 'RegisterUser')->name('users.RegisterUser');
});

Route::controller(AddressController::class)->group(function(){
    Route::get('/checkout/address/index', 'ShippingAddress')->name('checkouts.changeAddress');
    Route::get('/checkout/address/change/{id}', 'UpdateDefaultAddress')->name('UpdateDefaultAddress');
    Route::get('/checkout/address/create', 'CreateAddress')->name('createAddress');
    Route::post('/checkout/address/store', 'StoreAddress')->name('storeAddress');
});


Route::get('/payment/callback', [PaymentController::class, 'handlePaystackCallback']);
Route::post('/checkout/payment', [PaymentController::class, 'InitiatePayment'])->name('payment.checkout');
Route::get('flutter/callback', [PaymentController::class, 'handleFlutterCallback'])->name('flutter.callback');




Route::controller(UserController::class)->group(function(){
    Route::get('/accounts/index', 'Index')->name('users.account.index');
    Route::get('/account/orders', 'Orders')->name('users.orders');
    Route::get('/account/orders/details/{id}', 'OrderDetails')->name('users.orders.details');
    Route::get('/account/address', 'Addresses')->name('users.account.address');
    Route::get('/account/address/edit/{id}', 'EditAddress')->name('users.address.edit');
    Route::put('/account/address/update/{id}', 'UpdateAddress')->name('users.address.update');
    Route::get('/account/address/create', 'CreateAddress')->name('users.address.create'); 
    Route::post('/account/address/store/', 'storeAddress')->name('users.account.address.store');
    Route::get('/account/address/delete/{id}', 'AddressDelete')->name('users.address.delete');
    Route::get('/account/recent/products/', 'recentViews')->name('users.recent.views');
    Route::get('/account/order/payments', 'OrderPayments')->name('users.order.payments');
    Route::get('/accounts/settings', 'AccountSettings')->name('users.account.settings');
    Route::put('/accounts/settings/update', 'UpdateAccountSettings')->name('users.settings.update');
});

// 301 redirects for renamed category slugs (old => new)
$renamedCategories = [
    'reproductive-solution-for-men'      => 'mens-fertility-reproductive-health',
    'eye-and-ear-solution'               => 'eye-drops-ear-drops-vision-care',
    'blood-sugar-regulators'             => 'diabetes-blood-sugar-medications',
    'immune-boosters'                    => 'immune-system-boosters-vitamin-c',
    'anti-fungi'                         => 'antifungal-creams-tablets-pessaries',
    'clinical-laboratory-tools'          => 'diagnostic-test-kits-lab-supplies',
    'anti-biotics'                       => 'antibiotics-antibacterial-medications',
    'injectables'                        => 'injectable-medications-infusions',
    'infant-wellness'                    => 'baby-childrens-health-vitamins',
    'anti-malaria'                       => 'antimalarial-drugs-treatments',
    'vaccines'                           => 'vaccines-immunization-supplies',
    'chronic-health-conditions'          => 'chronic-illness-management-refills',
    'healthcare-equipment'               => 'home-medical-equipment-bp-monitors',
    'multivitamins'                      => 'daily-multivitamins-for-adults-kids',
    'cough-cold-and-catarrh'             => 'cough-cold-flu-allergy-relief',
    'elderly-health-solution'            => 'senior-citizen-geriatric-care',
    'sexual-health-for-women'            => 'womens-intimate-care-sexual-wellness',
    'blood-enrichmentiron-rich-elixirs'  => 'blood-tonics-iron-supplements',
    'physical-wellness-mass-builders'    => 'bodybuilding-whey-protein-mass-gainers',
    'digestive-wellness'                 => 'stomach-ulcer-digestive-health',
    'controlled-prescription-medication' => 'prescription-only-controlled-medicines',
    'household-hygiene-support'          => 'antiseptics-disinfectants-home-hygiene',
    'sexual-health-for-men'              => 'mens-sexual-health-performance',
    'cancer-fighting-therapies'          => 'oncology-specialty-cancer-medications',
    'skin-rejuvenation-lotions'          => 'skin-repair-anti-aging-body-lotions',
    'skin-care'                          => 'dermatological-skincare-acne-treatments',
    'general-wellness'                   => 'first-aid-everyday-health-wellness',
    'reproductive-solution-for-women'    => 'womens-fertility-conception-support',
    'heart-care-solutions'               => 'blood-pressure-heart-care-medications',
    'supplements'                        => 'dietary-nutritional-supplements',
    'pain-relief-medications'            => 'pain-relief-migraine-joint-care',
];
foreach ($renamedCategories as $old => $new) {
    Route::permanentRedirect("/catalogs/{$old}", "/catalogs/{$new}");
}

Route::controller(SearchController::class)->group(function(){
    Route::get('/catalogs/{hashid}/{slug}', '__invoke'); // redirect old two-segment catalog URLs
    Route::get('/catalogs/{id?}', '__invoke')->name('products.search');
});

Route::controller(PageController::class)->group(function(){
Route::get('/pages/about', 'AboutUs')->name('AboutUs');
Route::get('/pages/terms', 'Terms')->name('pages.terms');
Route::get('/pages/privacypolicy', 'PrivacyPolicy')->name('PrivacyPolicy');
Route::get('/pages/contactus', 'ContactUs')->name('contactUs');
});

Route::controller(PrescriptionController::class)->group(function(){

    Route::get('/upload/prescription', 'Index')->name('user.prescription');
    Route::post('/doctor/prescription', 'PrescriptionStore')->name('doctores.prescription');

});

Route::get('upload/sitemap', [SiteMapController::class, 'SiteMap'])->name('site.map');

Route::get('blogs', [BlogController::class, 'Index'])->name('blogs.index');
Route::get('blogs/details/{id}', [BlogController::class, 'LegacyDetails'])->name('blogs.details.legacy');
Route::get('blogs/{slug}', [BlogController::class, 'Details'])->name('blogs.details');
Route::get('/faq', [FaqController::class, '__invoke'])->name('faq.index');
Route::post('/contact/us/submit', [PageController::class, 'contactUsSubmit']);
Route::get('/page/services', [PageController::class, 'viewService']);