@extends('admin.Backend_layout.master')

@section('page-title')
  Manage Book
@endsection

@section('breadcrumb')
  <li class="active"><i class="fa fa-book"></i> Book</a></li>
    <li><strong>Manage Books</strong></li>
@endsection

@section('main-content')
<!-- Main content -->
    <section class="content">
      
      <!-- /.row -->
     <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title"> 
                    <a class="btn btn-danger btn-xm"><i class="fa fa-eye"></i></a>
                    <a class="btn btn-danger btn-xm"><i class="fa fa-eye-slash"></i></a>
                    <a class="btn btn-danger btn-xm"><i class="fa fa-trash"></i></a>
                    <a href="{{ Route('book.create') }}" class="btn btn-default btn-xm"><i class="fa fa-plus"></i></a>
              </h3>
              <div class="box-tools">
                <form action="/admin/book" method="GET">
                <div class="input-group input-group-sm" style="width: 250px;">
                  <input type="text" name="q" class="form-control pull-right" placeholder="Search" value="{{ request()->get('q') ?? '' }}">

                  <div class="input-group-btn">
                    <button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
                  </div>
                </div>
                </form>
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table class="table table-bordered">
                <thead style="background-color: #F8F8F8;">
                  @if ($books)
                  <tr>
                    <th width="4%"><input type="checkbox" name="" id="checkAll"></th>
                    <th width="25%">Title</th>
                    <th width="15%">Category</th>
                    <th width="15%">Author</th>
                    <th width="20%">Book Image</th>
                    <th width="10%">Status</th>
                    <th width="10%">Manage</th>
                  </tr>
                </thead>
                @foreach ( $books as $book )
                
                <tr>
                  <td><input type="checkbox" name="" id="" class="checkSingle"></td>
                  <td>{{ $book->title }}</td>
                  <td>{{ $book->category_id }}</td>
                  <td>{{ $book->author_id }}</td>
                  <td>
                      @if( $book->book_img == 'No image found' )
                        <img src="/uploads/no-img.png" class="img-thumbnail" width="100" height="100" alt="No image found">
                      @else
                        <img src="/uploads/{{ $book->book_img }}" class="img-thumbnail" width="100" height="100" alt="{{ $book->book_img }}">
                      @endif
                  </td>
                  <td>
                    @if( $book->status == 'DEACTIVE')
                      <a href="{{ Route('book.status', $book->id) }}" class="btn btn-danger btn-sm"><i class="fa fa-thumbs-down"></i></a>
                    @elseif ( $book->status == 'ACTIVE')
                      <a href="{{ Route('book.status', $book->id) }}" class="btn btn-info btn-sm"><i class="fa fa-thumbs-up"></i></a>
                    @elseif ( $book->status == 'UPCOMING')
                      <a href="{{ Route('book.status', $book->id) }}" class="btn btn-warning btn-sm"><i class="fa fa-clock-o"></i></a>
                    @endif
                  </td>
                  <td>
                      <a href="{{ Route('book.edit', $book->id) }}" class="btn btn-info btn-flat btn-sm"> <i class="fa fa-edit"></i></a>
                      <a href="{{ Route('book.delete', $book->id) }}" onclick="return confirm('Are You Sure You want to Delete This')" class="btn btn-danger btn-flat btn-sm"> <i class="fa fa-trash-o"></i></a>
                  </td>
                </tr>
                @endforeach

            </table>
            </div>
            <!-- /.box-body -->
              <div class="box-footer clearfix">
                        <div class="row">
                            <div class="col-sm-6">
                                <span style="display:block;font-size:15px;line-height:34px;margin:20px 0;">
                                    Showing {{($books->currentpage()-1)*$books->perpage()+1}} to {{ $books->currentpage()*(($books->perpage() < $books->total()) ? $books->perpage(): $books->total())}} of {{ $books->total()}} entries</span>
                            </div>
                          <div class="col-sm-6 text-right">
                           {{ $books->links() }}
                          </div>
                        </div>
                    </div>
                    @else
                    <div class="alert alert-danger">
                        No Books Found.
                    </div>
                    @endif
          </div>
            <!-- /.box-body -->
          </div>


    </section>
@endsection