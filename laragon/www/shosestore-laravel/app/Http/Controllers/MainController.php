<?php

namespace App\Http\Controllers;
use App\Models\checkout;
use Illuminate\Support\Str;
use App\Models\Cart;
use App\Models\Procced;
use App\Models\Comment;
use App\Models\Contact;
use App\Models\questionanswer;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\FaqcategoriesController;
use App\Models\Slider;
use App\Models\Product;
use App\Models\FeatureBanner;
use App\Models\FaqCategory;
use App\Models\Header;
use App\Models\Category;
use App\Models\Post;
use App\Models\footerinfo;
use App\Models\footerlinks;
use App\Models\aboutinfo;
use App\Models\brand;
use App\Models\team;
use App\Models\testimonials;
use App\Models\copyright;
class MainController extends Controller
{
    public function home(){
        $sliders = slider::all();
        $header = Header::first();
        $featureBanners = FeatureBanner::where('status', 1)
                            ->get()
                            ->keyBy('banner_type');

        $women_product = Product::where('for', 'women')->take(10)->get();
        $men_product = Product::where('for', 'men')->take(10)->get();
        $kid_product = Product::where('for', 'kid')->take(10)->get();
        $products = Product::all();


        $women_count = $women_product->count();
        $men_count = $men_product->count();
        $kid_count = $kid_product->count();
        $product_count = $products->count();

        $women_top_products = Product::where('for', 'women')->where('parent_category', 'top_selling')->take(10)->get();
        $men_top_products = Product::where('for', 'men')->where('parent_category', 'top_selling')->take(10)->get();
        $kid_top_products = Product::where('for', 'kid')->where('parent_category', 'top_selling')->take(10)->get();
        $top_products = Product::where('parent_category', 'top_selling')->take(10)->get();
        $posts = Post::take(4)->get();


        $footer_info = footerinfo::first();
        $usefull_links = footerlinks::where('position','usefull_links')->get();
        $my_accounts = footerlinks::where('position','my_account')->get();
        $customer_services = footerlinks::where('position','customer_service')->get();
        $copyright = Copyright::first();
        return view('welcome', compact('sliders', 'posts', 'footer_info', 'customer_services', 'usefull_links', 'my_accounts', 'copyright', 'top_products' ,'product_count','kid_top_products', 'women_top_products', 'men_top_products', 'women_count', 'men_count', 'kid_count', 'header', 'featureBanners', 'kid_product', 'men_product', 'women_product', 'products'));

    }

    public function about(){
        $sliders = slider::all();
        $header = Header::first();

        $aboutinfo = aboutinfo::first();
        $brands = brand::take('9')->get();
        $teams = team::take('9')->get();
        $testimonials = testimonials::take('9')->get();

        $footer_info = footerinfo::first();
        $usefull_links = footerlinks::where('position','usefull_links')->get();
        $my_accounts = footerlinks::where('position','my_account')->get();
        $customer_services = footerlinks::where('position','customer_service')->get();
        $copyright = Copyright::first();
        return view('about', compact('copyright', 'aboutinfo', 'brands', 'teams', 'testimonials','customer_services', 'footer_info', 'header', 'my_accounts', 'sliders', 'usefull_links'));
    }

    public function faq()
    {
        $sliders = slider::all();
        $header = Header::first();
        $footer_info = footerinfo::first();
        $usefull_links = footerlinks::where('position', 'usefull_links')->get();
        $my_accounts = footerlinks::where('position', 'my_account')->get();

        $categories = faqCategory::with('faqs')->get();

        $customer_services = footerlinks::where('position', 'customer_service')->get();
        $copyright = Copyright::first();

        return view('faq', get_defined_vars());
    }

    public function blog()
    {
        $sliders = slider::all();
        $header = Header::first();
        $footer_info = footerinfo::first();
        $usefull_links = footerlinks::where('position', 'usefull_links')->get();
        $my_accounts = footerlinks::where('position', 'my_account')->get();
        $popular_post = Post::latest()->take(4)->get();
        
        $categories = Category::withCount('posts')->get(); 

        $customer_services = footerlinks::where('position', 'customer_service')->get();
        $copyright = Copyright::first();

        $searchTerm = request()->get('q') ?? '';
        
        $blogs = Post::with(['user', 'category'])
                    ->where('title', 'LIKE', "%$searchTerm%")
                    ->latest()
                    ->paginate(4);

        return view('blog', get_defined_vars());
    }

    public function shop(){
        $sliders = slider::all();
        $header = Header::first();
        $footer_info = footerinfo::first();
        $usefull_links = footerlinks::where('position', 'usefull_links')->get();
        $my_accounts = footerlinks::where('position', 'my_account')->get();
        $popular_post = Post::latest()->take(4)->get();
        $categories = Category::withCount('posts')->get();



        $customer_services = footerlinks::where('position', 'customer_service')->get();
        $copyright = Copyright::first();

        $searchTerm = request()->get('q') ?? '';
        $products = Product::where('title', 'LIKE', "%$searchTerm%")->latest()->paginate(8);

        return view('shop', get_defined_vars());

    }
    public function contact(){
        $sliders = slider::all();
        $header = Header::first();
        $footer_info = footerinfo::first();
        $usefull_links = footerlinks::where('position', 'usefull_links')->get();
        $my_accounts = footerlinks::where('position', 'my_account')->get();

        $contact = Contact::first();

        $customer_services = footerlinks::where('position', 'customer_service')->get();
        $copyright = Copyright::first();


        return view('contact', get_defined_vars());

    } 
    public function contactinsert(Request $request){
        $data = $request->all();
        questionanswer::create($data);
        return redirect()->back();
        
    }

    public function categorysingle($slug){
        $category = Category::where('slug', $slug)->first();
        $posts = post::where('category_id', $category->id)->paginate(9);
        $categories = Category::all();


        $sliders = slider::all();
        $header = Header::first();
        $footer_info = footerinfo::first();
        $usefull_links = footerlinks::where('position', 'usefull_links')->get();
        $my_accounts = footerlinks::where('position', 'my_account')->get();
        $customer_services = footerlinks::where('position', 'customer_service')->get();
        $copyright = Copyright::first();


        return view('category', get_defined_vars());
    }

    public function categoryproduct($slug){
        $category = Category::where('slug', $slug)->first();
        $products = product::where('category_id', $category->id)->paginate(9);
        $categories = Category::all();


        $sliders = slider::all();
        $header = Header::first();
        $footer_info = footerinfo::first();
        $usefull_links = footerlinks::where('position', 'usefull_links')->get();
        $my_accounts = footerlinks::where('position', 'my_account')->get();
        $customer_services = footerlinks::where('position', 'customer_service')->get();
        $copyright = Copyright::first();


        return view('category_product', get_defined_vars());
    }


    public function blogsingle($slug){
        $sliders = slider::all();
        $header = Header::first();
        $footer_info = footerinfo::first();
        $usefull_links = footerlinks::where('position', 'usefull_links')->get();
        $my_accounts = footerlinks::where('position', 'my_account')->get();
        
        $categories = Category::withCount('posts')->get(); 

        $customer_services = footerlinks::where('position', 'customer_service')->get();
        $copyright = Copyright::first();

        
        
        $blogs = Post::where('slug', $slug)->firstOrFail();

        $relatedPosts = Post::where('category_id', $blogs->category_id)
            ->where('id', '!=', $blogs->id)
            ->latest()                      
            ->take(5)                       
            ->get();

        $comments = Comment::where('post_id', $blogs->id)->get();
        $comment_count = Comment::where('post_id', $blogs->id)->count();
        return view('blog_single', get_defined_vars());
    }

    public function productsingle($slug){
        $sliders = slider::all();
        $header = Header::first();
        $footer_info = footerinfo::first();
        $usefull_links = footerlinks::where('position', 'usefull_links')->get();
        $my_accounts = footerlinks::where('position', 'my_account')->get();
    
        $categories = Category::withCount('posts')->get(); 

        $product = Product::where('slug', $slug)->firstOrFail();

        $relatedproduct = Product::where('category_id', $product->category_id)->where('id', '!=', $product->id)->take(4)->latest()->get();
    
        $customer_services = footerlinks::where('position', 'customer_service')->get();
        $copyright = Copyright::first();
    
        return view('product_single', get_defined_vars());
    }

    public function commentstore(Request $request){
        $request->validate([
            'post_id' => 'required',
            'name' => 'required',
            'email' => 'required|email',
            'comment' => 'required',
        ]);

        $comment = Comment::create([
            'post_id' => $request->post_id,
            'name' => $request->name,
            'email' => $request->email,
            'comment' => $request->comment,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'name' => $comment->name,
                'comment' => $comment->comment,
                'created_at' => $comment->created_at->format('d-m-Y')
            ]);
        }

        return redirect()->back();
    }

    public function cartstore(Request $request){
        $data = $request->all();
        Cart::create($data);
        return redirect()->route('product.cart');

    }

public function checkout(Request $request)
{
    // URL se order_id lena
    $orderId = $request->query('order_id');

    // Is order_id ki saari proceeds entries fetch karna
    $proceedItems = Procced::where('order_id', $orderId)->get();

    // Bina Eloquent relationship ke product data map karna
    $cartDetails = $proceedItems->map(function ($item) {
        $product = Product::find($item->product_id);
        
        return [
            'product_title' => $product ? $product->title : 'Product Not Found',
            'qty'           => $item->total_qty,
            'price'         => $product ? $product->price : 0,
            'item_total'    => $product ? ($product->price * $item->total_qty) : 0,
        ];
    });

    // Subtotal aur GrandTotal calculate karna
    $grandTotal = $cartDetails->sum('item_total');

    // Layout variables (aapke baki variables)
    $header = Header::first();
    $footer_info = footerinfo::first();
    $usefull_links = footerlinks::where('position', 'usefull_links')->get();
    $my_accounts = footerlinks::where('position', 'my_account')->get();
    $customer_services = footerlinks::where('position', 'customer_service')->get();
    $copyright = Copyright::first();

    return view('checkout', get_defined_vars());

    }

    public function checkoutstore(Request $request)
    {
        $data = $request->all();
        Checkout::create($data);

        $orderId = $request->order_id;
        $productIds = Procced::where('order_id', $orderId)->pluck('product_id');
        
        Cart::whereIn('product_id', $productIds)->delete();
        
     
        return redirect()->route('order.page', ['order_id' => $orderId]);
    }
    public function proceed(Request $request)
    {
        // Unique Order ID generate karein
        $orderId = 'ORD-' . strtoupper(Str::random(6)); 

        // Loop through each product from cart
        if ($request->has('product_id')) {
            foreach ($request->product_id as $key => $productId) {
                Procced::create([
                    'order_id'   => $orderId,
                    'product_id' => $productId,
                    'total_qty'  => $request->total_qty[$key],
                    'total'      => $request->total ?? 0,
                ]);
            }
        }

        // Redirect to checkout with order_id
        return redirect()->route('checkout.page', ['order_id' => $orderId]);
    }
    public function orderSuccess(Request $request)
    {
        $orderId = $request->query('order_id');

        if (!$orderId) {
            return redirect()->route('main.all');
        }

        $billing = Checkout::where('order_id', $orderId)->first();

        if (!$billing) {
            return redirect()->route('main.all');
        }

        $proceedItems = Procced::where('order_id', $orderId)->get();

        $cartDetails = $proceedItems->map(function ($item) {
            $product = Product::find($item->product_id);
            
            return [
                'product_title' => $product ? $product->title : 'Product Removed',
                'product_image' => $product ? $product->product_image : null,
                'qty'           => $item->total_qty,
                'price'         => $product ? $product->price : 0,
                'item_total'    => $product ? ($product->price * $item->total_qty) : 0,
            ];
        });

        $grandTotal = $cartDetails->sum('item_total');

        $header = Header::first();
        $footer_info = footerinfo::first();
        $usefull_links = footerlinks::where('position', 'usefull_links')->get();
        $my_accounts = footerlinks::where('position', 'my_account')->get();
        $customer_services = footerlinks::where('position', 'customer_service')->get();
        $copyright = Copyright::first();

        return view('order', compact(
            'billing', 
            'cartDetails', 
            'grandTotal', 
            'orderId', 
            'header', 
            'footer_info', 
            'usefull_links', 
            'my_accounts', 
            'customer_services', 
            'copyright'
        ));
    }
}
