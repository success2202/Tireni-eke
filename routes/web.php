<?php

// use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ManagePagesController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\AboutController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SliderController;
use Mews\Captcha\Facades\Captcha;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::group(['prefix' => 'manage', 'as' => 'admin.', 'middleware' => ['auth']], function(){
    Route::get('/', [AdminDashboardController::class, 'Index'])->name('index');
    Route::get('/index', [AdminDashboardController::class, 'Index'])->name('home');


Route::controller(ManagePagesController::class)->group(function(){
        Route::get('/pages', 'Index')->name('manage.pages');
        Route::get('/pages/create/',  'PagesCreate')->name('Pages.Create');
        Route::post('/pages/store/', 'PagesStore')->name('PagesStore');
        Route::get('/pages/edit/{slug}',  'PagesEdit')->name('PagesEdit');
        Route::post('/pages/update/{slug}', 'PagesUpdate')->name('PagesUpdate');
        Route::delete('/pages/delete/{slug}',  'PagesDelete')->name('PagesDelete');
        Route::post('/pages/activate/{slug}',  'PagesActivate')->name('PagesActivate');
        Route::post('/pages/disable/{slug}',  'PagesDisable')->name('PagesDisable');
        Route::get('/pages/submenu/{slug}',  'GetSubMenus')->name('page.getSubmenu');
    });

    Route::controller(AboutController::class)->group(function(){
        Route::get('/blog', 'Index')->name('about.index');
        Route::get('/blog/create', 'AboutCreate')->name('AboutCreate');
        Route::post('/blog/store', 'AboutStore')->name('AboutStore');
        Route::get('/blog/edit/{slug}', 'AboutEdit')->name('AboutEdit');
        Route::post('/blog/update/{slug}', 'AboutUpdate')->name('AboutUpdate');
        Route::delete('/blog/delete/{slug}', 'AboutDelete')->name('AboutDelete');
        Route::post('/blog/activate/{slug}', 'AboutActivate')->name('AboutActivate');
        Route::post('/blog/diabled/{slug}', 'AboutDisable')->name('AboutDisable');
    });
  
    Route::controller(SliderController::class)->group(function(){
        Route::get('/settings/sliders/index', 'Index')->name('settings.sliders');
        Route::get('/settings/sliders/create', 'CreateSlider')->name('sliderCreate');
        Route::post('/settings/sliders/store', 'StoreSlider')->name('sliderStore');
        Route::get('/settings/sliders/edit/{slug}', 'EditSlider')->name('sliderEdit');
        Route::post('/settings/sliders/update/{slug}', 'UpdateSlider')->name('sliderUpdate');
        Route::delete('/settings/sliders/delete/{slug}', 'DeleteSlider')->name('sliderDelete');
        Route::post('/settings/sliders/activate/{slug}', 'ActivateSlider')->name('sliderActivate');
        Route::post('/settings/sliders/deactivate/{slug}', 'DeactivateSlider')->name('sliderDeactivate');
    });

    Route::controller(SettingsController::class)->group(function(){
        Route::get('/settings/index', 'Index')->name('settings.index');
        Route::get('/settings/testimonias', 'Testimonials')->name('settings.testimonials');
        Route::get('/settings/socials', 'Socials')->name('settings.socials');
        Route::get('/settings/about', 'Abouts')->name('settings.abouts');
        Route::get('/settings/add/testimonial', 'CreateTestimonial')->name('settings.createTestimonial');
        Route::post('/settings/store/testimonial', 'StoreTestimonial')->name('settings.storeTestimonial');
        Route::get('/settings/edit/testimonial/{slug}', 'EditTestimonial')->name('settings.editTestimonial');
        Route::post('/settings/update/testimonial/{slug}', 'UpdateTestimonial')->name('settings.updateTestimonial');
        Route::delete('/settings/delete/testimonial/{slug}', 'DeleteTestimonial')->name('settings.deleteTestimonial');
        Route::post('/settings/update/socials', 'UpdateSocials')->name('settings.updateSocials');
        Route::post('/settings/update/settings', 'UpdateSettings')->name('settings.updateSettings');
        Route::get('/admin/user', 'UserAccount')->name('userAccount');
        Route::post('/admin/uuser/account', 'UpdateAccount')->name('UpdateAccount');
        
        Route::get('/website/settings/privacypolicy',  'PrivacyPolicy')->name('settings.privacyPolicy');
        Route::get('/website/settings/privacypolicy/create',  'PrivacyPolicyCreate')->name('settings.createprivacy');
        Route::post('/website/settings/privacypolicy/store',  'PrivacyPolicyStore')->name('settings.storePrivacy');
        Route::get('/website/settings/edit/privacypolicy/{slug}',  'PrivacyPolicyEdit')->name('settings.privaprivacyEdit');
        Route::post('/website/update/privacypolicy/{slug}',  'PrivaprivacyUpdate')->name('settings.privaprivacyUpdate');
        Route::delete('/website/delete/privacypolicy/{slug}',  'PrivacyPolicyDelete')->name('settings.privaprivacyDelete');
        Route::get('/website/settings/terms/conditions',  'TermsConditions')->name('settings.termsConditions');
        Route::get('/website/settings/termsConditions/create',  'TermsConditionsCreate')->name('settings.createtermsConditions');
        Route::post('/website/settings/termsConditions/create',  'TermsConditionsStore')->name('settings.storetermsConditions');
        Route::get('/website/edit/termsConditions/{slug}',  'TermsConditionsEdit')->name('settings.termsConditionsEdit');
        Route::post('/website/update/termsConditions/{slug}',  'TermsConditionsUpdate')->name('settings.termsConditionsUpdate');
        Route::delete('/website/delete/termsConditions/{slug}',  'TermsConditionsDelete')->name('settings.termsConditionsDelete');
    });

  
});




Route::controller(HomeController::class)->group(function ()
{
    Route::get('/', 'Index')->name('users.home');
    Route::get('/about-us', 'AboutUs')->name('users.about-us');
    Route::get('/contact-us', 'ContactUs')->name('users.contact-us'); 
    Route::post('/contact/form', 'ContactForm')->middleware('throttle:contact')->name('contact-us');
    Route::get('/pages/terms', 'Terms')->name('pages.terms');
    Route::get('/pages/privacypolicy', 'PrivacyPolicy')->name('PrivacyPolicy');
});



Route::get('/refresh-captcha', function () {
    return response()->json(['captcha' => captcha_src()]);
})->middleware('throttle:forms')->name('refresh.captcha');



// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__.'/auth.php';
