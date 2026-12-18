<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Author;
use App\Models\Country;
use App\Models\Book;
use File;

class BookController extends Controller
{
    public function index() {

        $searchTerm = request()->get('q') ?? '';
        $books = Book::where('title', 'LIKE', "%$searchTerm%" )->latest()->paginate(15);
        return view("admin.book.index")
        ->with(compact('books'));
    }

    public function create() {
        $categories = Category::get();
        $authors = Author::get();
        $countries = Country::get();
        return view("admin.book.create")
            ->with(compact('categories', 'authors', 'countries'));
    }

    public function store(Request $request) 
    {

        $request->validate([
            'title' => 'required|string|max:100',
            'slug' => 'required|string|max:100',
            'category_id' => 'not_in:0',
            'author_id' => 'not_in:0',
            'availability' => 'required|string|max:100',
            'price' => 'required|string|max:100',
            'country_of_publisher' => 'not_in:none',
            'book_img' => 'required|image|mimes:jpeg,jpg,png,gif|max:2048'
        ], [
            'title.required'=> 'Title Should Not Be Empty',
            'slug.required'=> 'Slug Should Not Be Empty',
            'category_id.not_in'=> 'Category Should Not Be Empty',
            'author_id.not_in'=> 'Author Should Not Be Empty',
            'availability.required'=> 'Availability Should Not Be Empty',
            'price.required'=> 'Price Should Not Be Empty',
            'country_of_publisher.not_in'=> 'Country Of The Publisher Should Not Be Empty',
            'book_img.required'=> 'Book Image Should Not Be Empty',
            'book_img.image'=> 'Book Image Should Be An Image',
            'book_img.mimes'=> 'Please Enter Valid Image File',
            'book_img.max'=> 'Book Image Should Not Be Greater Than 2MB'
        ]);

        $fileName = null;
        if (request()->hasFile('book_img'))
        {
            $file = request()->file('book_img');
            $fileName = md5($file->getClientOriginalName()) . time() . '.' . $file->getClientOriginalExtension(); 
            $file->move('./uploads/', $fileName);
        }

        Book::create([
            'category_id'=> $request->get('category_id'),
            'author_id'=> $request->get('author_id'),
            'title'=> $request->get('title'),
            'slug'=> $request->get('slug'),
            'availability'=> $request->get('availability'),
            'price'=> $request->get('price'),
            'rating'=> $request->get('rating'),
            'publisher'=> $request->get('publisher'),
            'country_of_publisher'=> $request->get('country_of_publisher'),
            'isbn'=> $request->get('isbn'),
            'audience'=> $request->get('audience'),
            'format'=> $request->get('format'),
            'language'=> $request->get('language'),
            'description'=> $request->get('description'),
            'total_pages'=> $request->get('total_pages'),
            'downloaded'=> $request->get('downloaded'),
            'edition_number'=> $request->get('edition_number'),
            'recommended'=> $request->get('recommended'),
            'book_img'=> $fileName,
            'status'=> $request->get('status'),
            'book_upload'=>'No Books Uploaded',
            'isbn_10'=> $request->get('isbn_10'),
        ]);

        return redirect()->Route('book.all')
            ->with('created', 'Book Added Successfully.');
    }

    public function edit($id) {
        
        $book = Book::findOrFail($id);
        $categories = Category::get();
        $countries = Country::get();
        $authors = Author::get();
        return view("admin.book.edit")
            ->with(compact('book', 'categories', 'authors', 'countries'));
    }

    public function update(request $request, $id) 
    {
        $book = Book::findOrFail($id);
        
         $request->validate([
            'title' => 'required|string|max:100',
            'slug' => 'required|string|max:100',
            'category_id' => 'not_in:0',
            'author_id' => 'not_in:0',
            'availability' => 'required|string|max:100',
            'price' => 'required|string|max:100',
            'country_of_publisher' => 'not_in:none'
        ], [
            'title.required'=> 'Title Should Not Be Empty',
            'slug.required'=> 'Slug Should Not Be Empty',
            'category_id.not_in'=> 'Category Should Not Be Empty',
            'author_id.not_in'=> 'Author Should Not Be Empty',
            'availability.required'=> 'Availability Should Not Be Empty',
            'price.required'=> 'Price Should Not Be Empty',
            'country_of_publisher.not_in'=> 'Country Of The Publisher Should Not Be Empty'
        ]);

        $currentImage = $book->book_img; 
        $fileName = null;
        if (request()->hasFile('book_img'))
        {
            $file = request()->file('book_img');
            $fileName = md5($file->getClientOriginalName()) . time() . '.' . $file->getClientOriginalExtension(); 
            $file->move('./uploads/', $fileName);
        }

        if (File::exists('./uploads/' .$currentImage) ) {
            File::delete('./uploads/' .$currentImage);
        }

        $book->update([
            'category_id'=> $request->get('category_id'),
            'author_id'=> $request->get('author_id'),
            'title'=> $request->get('title'),
            'slug'=> $request->get('slug'),
            'availability'=> $request->get('availability'),
            'price'=> $request->get('price'),
            'rating'=> $request->get('rating'),
            'publisher'=> $request->get('publisher'),
            'country_of_publisher'=> $request->get('country_of_publisher'),
            'isbn'=> $request->get('isbn'),
            'audience'=> $request->get('audience'),
            'format'=> $request->get('format'),
            'language'=> $request->get('language'),
            'description'=> $request->get('description'),
            'total_pages'=> $request->get('total_pages'),
            'downloaded'=> $request->get('downloaded'),
            'edition_number'=> $request->get('edition_number'),
            'recommended'=> $request->get('recommended'),
            'book_img'=>($fileName) ? $fileName : $currentImage,
            'book_upload'=>'No Books Uploaded',
            'isbn_10'=>$request->get('isbn_10'),
        ]);

        return redirect()->Route('book.all')
            ->with('updated', 'Book Updated Successfully.');
    }

    public function delete($id) {
        $book = Book::findOrFail($id);

        $currentImage = $book->book_img; 

        $book->delete();
 
        if (File::exists('./uploads/' .$currentImage) ) {
            File::delete('./uploads/' .$currentImage);
        }

        return redirect()->Route('book.all')
            ->with('deleted', 'Book Deleted Successfully.');
    }

    public function status($id) {
        $book = Book::findOrFail($id);

        if ( $book->status == 'DEACTIVE') {
            $newStatus = 'ACTIVE';
        } elseif ( $book->status == 'ACTIVE') {
            $newStatus = 'UPCOMING';
        } elseif ( $book->status == 'UPCOMING') {
            $newStatus = 'DEACTIVE';
        }

        $book->update([
            'status'=> $newStatus
        ]);

        return redirect()->Route('book.all')
            ->with('statusupdated', 'Book Status Updated Successfully.');
    }
}
