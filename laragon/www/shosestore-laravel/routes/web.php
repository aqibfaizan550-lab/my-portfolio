<?php
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\CopyrightController;
use App\Http\Controllers\Admin\footerinfoController;
use App\Http\Controllers\Admin\FooterLinksController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\HeaderController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\AboutinfoController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FaqcategoriesController;
use Illuminate\Support\Facades\Route;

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

Route::controller(MainController::class)->group(function(){
    Route::get('/', 'home')->name('main.all');
    Route::get('/about', 'about')->name('about.page');
    Route::get('/blog', 'blog')->name('blog.page');
    Route::get('/faq', 'faq')->name('faq.page');
    Route::get('/shop', 'shop')->name('shop.page');
    Route::get('/contact', 'contact')->name('contact.page');
    Route::post('/contact/insert', 'contactinsert')->name('contact.insert');
    Route::get('/blog/category/{slug}', 'categorysingle')->name('category.single');
    Route::get('/shop/category/{slug}', 'categoryproduct')->name('category.product');
    Route::get('/blog/{slug}', 'blogsingle')->name('blog.single');
    Route::post('/comment/store', 'commentstore')->name('comment.store');
    Route::get('/product/{slug}', 'productsingle')->name('product.single');
    Route::post('/cart/store', 'cartstore')->name('cart.store');
    Route::post('/product/procced', 'proceed')->name('proceed.store');
    Route::get('/checkout/', 'checkout')->name('checkout.page');
    Route::post('/checkout/store', 'checkoutstore')->name('checkout.store');
    Route::get('/order', [MainController::class, 'orderSuccess'])->name('order.page');
});

Route::controller(CartController::class)->group(function(){
    Route::get('/cart', 'index')->name('product.cart');
    Route::get('/cart/delete/{id}', 'delete')->name('cart.remove');
});
Route::controller(footerinfoController::class)->group(function(){
    Route::get('/admin/footerinfo/all', 'index')->name('footerinfo.all');
    Route::get('/admin/footerinfo/add', 'add')->name('footerinfo.add');
    Route::post('/admin/footerinfo/store', 'store')->name('footerinfo.store');
    Route::get('/admin/footerinfo/edit/{id}', 'edit')->name('footerinfo.edit');
    Route::post('/admin/footerinfo/update/{id}', 'update')->name('footerinfo.update');
    Route::get('/admin/footerinfo/delete/{id}', 'delete')->name('footerinfo.delete');

});

Route::controller(FaqController::class)->group(function(){
    Route::get('/admin/faq/all', 'index')->name('faq.all');
    Route::get('/admin/faq/add', 'add')->name('faq.add');
    Route::post('/admin/faq/store', 'store')->name('faq.store');
    Route::get('/admin/faq/edit/{id}', 'edit')->name('faq.edit');
    Route::post('/admin/faq/update/{id}', 'update')->name('faq.update');
    Route::get('/admin/faq/delete/{id}', 'delete')->name('faq.delete');

});

Route::controller(CustomerController::class)->group(function(){
    Route::get('/admin/customer/all', 'index')->name('info.all');
    Route::get('/admin/customer/read/{id}', 'read')->name('info.read');
});

Route::controller(FaqcategoriesController::class)->group(function(){
    Route::get('/admin/faqcategories/all', 'index')->name('faqcategories.all');
    Route::get('/admin/faqcategories/add', 'add')->name('faqcategories.add');
    Route::post('/admin/faqcategories/store', 'store')->name('faqcategories.store');
    Route::get('/admin/faqcategories/edit/{id}', 'edit')->name('faqcategories.edit');
    Route::post('/admin/faqcategories/update/{id}', 'update')->name('faqcategories.update');
    Route::get('/admin/faqcategories/delete/{id}', 'delete')->name('faqcategories.delete');

});


Route::controller(FooterLinksController::class)->group(function(){
    Route::get('/admin/footerlinks/all', 'index')->name('footerlinks.all');
    Route::get('/admin/footerlinks/add', 'add')->name('footerlinks.add');
    Route::post('/admin/footerlinks/store', 'store')->name('footerlinks.store');
    Route::get('/admin/footerlinks/edit/{id}', 'edit')->name('footerlinks.edit');
    Route::post('/admin/footerlinks/update/{id}', 'update')->name('footerlinks.update');
    Route::get('/admin/footerlinks/delete/{id}', 'delete')->name('footerlinks.delete');

});

Route::controller(BrandController::class)->group(function(){
    Route::get('/admin/brand/all', 'index')->name('brand.all');
    Route::get('/admin/brand/add', 'add')->name('brand.add');
    Route::post('/admin/brand/store', 'store')->name('brand.store');
    Route::get('/admin/brand/edit/{id}', 'edit')->name('brand.edit');
    Route::post('/admin/brand/update/{id}', 'update')->name('brand.update');
    Route::get('/admin/brand/delete/{id}', 'delete')->name('brand.delete');

});

Route::controller(TeamController::class)->group(function(){
    Route::get('/admin/team/all', 'index')->name('team.all');
    Route::get('/admin/team/add', 'add')->name('team.add');
    Route::post('/admin/team/store', 'store')->name('team.store');
    Route::get('/admin/team/edit/{id}', 'edit')->name('team.edit');
    Route::post('/admin/team/update/{id}', 'update')->name('team.update');
    Route::get('/admin/team/delete/{id}', 'delete')->name('team.delete');

});

Route::controller(TestimonialController::class)->group(function(){
    Route::get('/admin/testimonial/all', 'index')->name('testimonials.all');
    Route::get('/admin/testimonial/add', 'add')->name('testimonials.add');
    Route::post('/admin/testimonial/store', 'store')->name('testimonials.store');
    Route::get('/admin/testimonial/edit/{id}', 'edit')->name('testimonials.edit');
    Route::post('/admin/testimonial/update/{id}', 'update')->name('testimonials.update');
    Route::get('/admin/testimonial/delete/{id}', 'delete')->name('testimonials.delete');

});

Route::controller(AboutinfoController::class)->group(function(){
    Route::get('/admin/aboutinfo/all', 'index')->name('aboutinfo.all');
    Route::get('/admin/aboutinfo/add', 'add')->name('aboutinfo.add');
    Route::post('/admin/aboutinfo/store', 'store')->name('aboutinfo.store');
    Route::get('/admin/aboutinfo/edit/{id}', 'edit')->name('aboutinfo.edit');
    Route::post('/admin/aboutinfo/update/{id}', 'update')->name('aboutinfo.update');
    Route::get('/admin/aboutinfo/delete/{id}', 'delete')->name('aboutinfo.delete');

});

Route::controller(ContactController::class)->group(function(){
    Route::get('/admin/contact/all', 'index')->name('contact.all');
    Route::get('/admin/contact/add', 'add')->name('contact.add');
    Route::post('/admin/contact/store', 'store')->name('contact.store');
    Route::get('/admin/contact/edit/{id}', 'edit')->name('contact.edit');
    Route::post('/admin/contact/update/{id}', 'update')->name('contact.update');
    Route::get('/admin/contact/delete/{id}', 'delete')->name('contact.delete');
});

Route::controller(CopyrightController::class)->group(function(){
    Route::get('/admin/Copyright/all', 'index')->name('copyright.all');
    Route::get('/admin/Copyright/add', 'add')->name('copyright.add');
    Route::post('/admin/Copyright/store', 'store')->name('copyright.store');
    Route::get('/admin/Copyright/edit/{id}', 'edit')->name('copyright.edit');
    Route::post('/admin/Copyright/update/{id}', 'update')->name('copyright.update');
    Route::get('/admin/Copyright/delete/{id}', 'delete')->name('copyright.delete');

});

Route::controller(CategoryController::class)->group(function(){
    Route::get('/admin/category/all', 'index')->name('category.all');
    Route::get('/admin/category/add', 'add')->name('category.add');
    Route::post('/admin/category/store', 'store')->name('category.store');
    Route::get('/admin/category/edit/{id}', 'edit')->name('category.edit');
    Route::post('/admin/category/update/{id}', 'update')->name('category.update');
    Route::get('/admin/category/delete/{id}', 'delete')->name('category.delete');

});



Route::controller(sliderController::class)->group(function(){
    Route::get('/admin/slider/all', 'index')->name('slider.all');
    Route::get('/admin/slider/add', 'add')->name('slider.add');
    Route::post('/admin/slider/store', 'store')->name('slider.store');
    Route::get('/admin/slider/edit/{id}', 'edit')->name('slider.edit');
    Route::put('/admin/slider/update/{id}', 'update')->name('slider.update');
    Route::get('/admin/slider/delete/{id}', 'delete')->name('slider.delete');
 
});

Route::controller(productController::class)->group(function(){
    Route::get('/admin/product/all', 'index')->name('product.all');
    Route::get('/admin/product/add', 'add')->name('product.add');
    Route::post('/admin/product/store', 'store')->name('product.store');
    Route::get('/admin/product/edit/{id}', 'edit')->name('product.edit');
    Route::post('/admin/product/update/{id}', 'update')->name('product.update');
    Route::get('/admin/product/delete/{id}', 'delete')->name('product.delete');

});

Route::controller(postController::class)->group(function(){
    Route::get('/admin/post/all', 'index')->name('post.all');
    Route::get('/admin/post/add', 'add')->name('post.add');
    Route::post('/admin/post/store', 'store')->name('post.store');
    Route::get('/admin/post/edit/{id}', 'edit')->name('post.edit');
    Route::put('/admin/post/update/{id}', 'update')->name('post.update');
    Route::get('/admin/post/delete/{id}', 'delete')->name('post.delete');
});



Route::controller(HeaderController::class)->group(function(){
    Route::get('/admin/header/all', 'index')->name('header.all');
    Route::get('/admin/header/add', 'add')->name('header.add');
    Route::post('/admin/header/store', 'store')->name('header.store');
    Route::get('/admin/header/edit/{id}', 'edit')->name('header.edit');
    Route::put('/admin/header/update/{id}', 'update')->name('header.update');
    Route::get('/admin/header/delete/{id}', 'delete')->name('header.delete');
});


Route::get('/admin', function () {
    return view('auth.register');
});

use App\Http\Controllers\Admin\FeatureBannerController;

Route::prefix('admin')->group(function () {
    Route::get('/feature-banner/all', [FeatureBannerController::class, 'all'])->name('admin.feature_banner.all');
    Route::get('/feature-banner/add', [FeatureBannerController::class, 'add'])->name('admin.feature_banner.add');
    Route::post('/feature-banner/store', [FeatureBannerController::class, 'store'])->name('admin.feature_banner.store');
    Route::get('/feature-banner/edit/{id}', [FeatureBannerController::class, 'edit'])->name('admin.feature_banner.edit');
    Route::post('/feature-banner/update/{id}', [FeatureBannerController::class, 'update'])->name('admin.feature_banner.update');
    Route::get('/feature-banner/delete/{id}', [FeatureBannerController::class, 'delete'])->name('admin.feature_banner.delete');
});

Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
