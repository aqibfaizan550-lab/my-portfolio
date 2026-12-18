@extends('admin.backend_layout.master')

@section('page-title')
Edit Book
@endsection

@section('breadcrumb')
<li class="active"><i class="fa fa-book"></i> Book</a></li>
<li><strong>Edit Book</strong></li>
@endsection

@section('main-content')
<section class="content">

  <!-- SELECT2 EXAMPLE -->
  <!-- form start -->
   <form name="formEdit" id="formEdit" method="POST" action="{{ Route('book.update', $book->id) }}" enctype="multipart/form-data">
    @csrf 
    @method('PUT')
  <div class="box box-primary">
    <!-- /.box-header -->
    <div class="box-body">
      <!-- row start -->
      <div class="row"> 
            <div class="col-xs-6">
              
              <div class="form-group @error('title') has-error @enderror">
                <label for="title">Title <span class="text text-red">*</span></label>
                  <input type="text" name="title" class="form-control" id="title" placeholder="Title" value="{{ old('title', $book->title) }}">
                  @error('title')
                        <span class="label label-danger">{{ $message }}</span>
                  @enderror
                </div>

                <div class="form-group @error('slug') has-error @enderror">
                <label for="slug">Slug <span class="text text-red">*</span></label>
                  <input type="text" name="slug" class="form-control" id="slug" placeholder="Slug" value="{{ old('slug', $book->slug) }}">
                  @error('slug')
                        <span class="label label-danger">{{ $message }}</span>
                  @enderror
                </div>

                <div class="form-group @error('category_id') has-error @enderror">
                  <label>Category <span class="text text-red">*</span></label>
                  <select class="form-control" name="category_id" id="category_id" style="width: 100%;">
                    <option value="0"> -- Select Category -- </option>
                    @foreach($categories as $category)
                      <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->title }}
                      </option>
                    @endforeach
                  </select>
                  @error('category_id')
                        <span class="label label-danger">{{ $message }}</span>
                  @enderror

                </div>
                <div class="form-group @error('author_id') has-error @enderror">
                  <label>Author <span class="text text-red">*</span></label>
                  <select class="form-control" name="author_id" id="author_id" style="width: 100%;">
                    <option value="0"> -- Select Author -- </option>
                    @foreach($authors as $author)
                      <option value="{{ $author->id }}" {{ old('author_id', $book->author_id) == $author->id ? 'selected' : '' }}>
                        {{ $author->title }}
                      </option>
                    @endforeach
                  </select>
                  @error('author_id')
                        <span class="label label-danger">{{ $message }}</span>
                  @enderror
                </div>

                <div class="form-group @error('availability') has-error @enderror">
                  <label for="availability">Availability <span class="text text-red">*</span></label>
                  <input type="text" class="form-control" name="availability" id="availability" placeholder="Availability" value="{{ old('availability', $book->availability) }}">
                  @error('availability')
                        <span class="label label-danger">{{ $message }}</span>
                  @enderror
                </div>

            <div class="form-group @error('price') has-error @enderror">
              <label for="price">Price: <span class="text text-red">*</span></label> 
              <input type="text" class="form-control" name="price" id="price" placeholder="Price" value="{{ old('price', $book->price) }}">
              @error('price')
                        <span class="label label-danger">{{ $message }}</span>
              @enderror
              </div>

              <div class="form-group">
                <label for="publisher">Publisher</label>
                <input type="text" class="form-control" name="publisher" id="publisher" placeholder="Publisher" value="{{ $book->publisher }}">
              </div>

              <div class="form-group @error('country_of_publisher') has-error @enderror">
                      <label>Country Of Publisher <span class="text text-red">*</span></label>
                      <select class="form-control select2" name="country_of_publisher" id="country_of_publisher"
                        style="width: 100%;">
                        <option value="none"> -- Select Country Of Publisher -- </option>
                        @foreach($countries as $country)
                          <option value="{{ $country->name }}" {{ old('country_of_publisher', $book->country_of_publisher) == $country->name ? 'selected' : '' }}>{{ $country->name }}</option>
                        @endforeach
                      </select>
                      @error('country')
                        <span class="label label-danger">{{ $message }}</span>
                      @enderror
                    </div>

              <div class="form-group">
                <label for="isbn">ISBN</label>
                <input type="text" class="form-control" name="isbn" id="isbn" placeholder="ISBN" value="{{ $book->isbn }}">
              </div>

                <div class="form-group">
                  <label for="isbn_10">ISBN-10</label>
                  <input type="text" class="form-control" name="isbn_10" id="isbn_10" placeholder="ISBN-10" value="{{ $book->isbn_10 }}">
                </div>
            </div>
              
            <div class="col-xs-6">
                <div class="form-group">
                  <label for="book_img">Book Image</label>
                  <input type="file" class="form-control" name="book_img" id="book_img" >
                  <small class="label label-warning">Cover Photo will be uploaded</small>
                </div>
                <div class="form-group">
                  <label for="book_upload">Book Upload</label>
                  <input type="file" class="form-control" name="book_upload" id="book_upload" >
                  <small class="label label-warning">Book (PDF) will be uploaded </small>
                </div>
              <div class="form-group">
                  <label for="audience">Audience</label>
                  <input type="text" class="form-control" name="audience" id="audience" placeholder="Audience" value="{{ $book->audience }}">
                </div>

                <div class="form-group">
                  <label for="format">Format</label>
                  <input type="text" class="form-control" name="format" id="format" placeholder="Format" value="{{ $book->format }}">
                </div>

                <div class="form-group">
                  <label for="language">Language</label>
                  <input type="text" class="form-control" name="language" id="language" placeholder="Language" value="{{ $book->language }}">
                </div>
                <div class="form-group">
                  <label for="total_pages">Total Pages</label>
                  <input type="text" class="form-control" name="total_pages" id="total_pages" placeholder="Total Pages" value="{{ $book->total_pages }}">
                </div>
                <div class="form-group">
                  <label for="edition_number">Edition Number</label>
                  <input type="text" class="form-control" name="edition_number" id="edition_number" placeholder="Edition Number" value="{{ $book->edition_number }}">
                </div>

                <div class="form-group">
                  <label>Recomended</label>
                  <select class="form-control" name="recomended" id="recomended" style="width: 100%;">
                    <option value="none">-- Select Recomended --</option>
                    <option value="yes">Recomended</option>
                    <option value="no">Not Recomended</option>
                  </select>
                </div>

                <div class="form-group">
                  <label for="description">Description <span class="text text-red">*</span></label>
                  <textarea class="form-control" name="description" rows="5" id="description" placeholder="Description">value{{ $book->description }}</textarea>
                </div>
            </div>
        </div>

          <!-- row end -->

    </div>
    <!-- /.box-body -->
    <div class="box-footer">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ Route('book.all') }}" type="reset" class="btn btn-danger">Cancel</a>
      </div>
  </div>
  <!-- /.box -->

  <!-- form end -->
</form>
</section>
@endsection