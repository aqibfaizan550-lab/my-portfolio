@extends('admin.backend_layout.master')

@section('page_title')
 Manage Category 
@endsection

@section('breadcrumb')

<li><a href="#"><i class="fa fa-list"></i>  Category</a></li>
<li><strong>Manage Category</strong></li>
@endsection

@section('main-content')

   <section class="content">
      
      <!-- /.row -->
     <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title"> 
                    <a class="btn btn-danger btn-xm"><i class="fa fa-eye"></i></a>
                    <a class="btn btn-danger btn-xm"><i class="fa fa-eye-slash"></i></a>
                    <a class="btn btn-danger btn-xm"><i class="fa fa-trash"></i></a>
                    <a href="{{ Route('category.create') }} " class="btn btn-default btn-xm"><i class="fa fa-plus"></i></a>
              </h3>
              <div class="box-tools">
                <form method="GET" action="/admin/category">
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
                @if( $categories )
                <thead style="background-color: #F8F8F8;">
                  <tr>
                    <th width="4%"><input type="checkbox" name="" id="checkAll"></th>
                    <th width="70%">Title</th>
                    <th width="10%">Status</th>
                    <th width="10%">Manage</th>
                  </tr>
                </thead>
                @foreach ( $categories as $category )
                <tr>
                  <td><input type="checkbox" name="" id="" class="checkSingle"></td>
                  <td>{{ $category->title }}</td>
                  <td>
                    @if( $category->status == 'DEACTIVE' )
                    <a href="{{ Route('category.status', $category->id) }}" class="btn btn-danger btn-sm"><i class="fa fa-thumbs-down"></i></a>
                    @else
                    <a href="{{ Route('category.status', $category->id) }}" class="btn btn-info btn-sm"><i class="fa fa-thumbs-up"></i></a>
                    @endif
                  </td>
                  <td>
                      <a href="{{ Route('category.edit', $category->id) }}" class="btn btn-info btn-flat btn-sm"> <i class="fa fa-edit"></i></a>
                      <a href="{{ Route('category.delete', $category->id) }}" onclick="return confirm('Are You Sure You Want to Delete This')" class="btn btn-danger btn-flat btn-sm"> <i class="fa fa-trash-o"></i></a>
                  </td>
                </tr>
                @endforeach
            </table>
            </div>
            @else
            <div class="alert alert-danger">
                No Categories Found.
            </div>
            @endif
            <!-- /.box-body -->
              <div class="box-footer clearfix">
                        <div class="row">
                            <div class="col-sm-6">
                                <span style="display:block;font-size:15px;line-height:34px;margin:20px 0;">
                                    Showing {{($categories->currentpage()-1)*$categories->perpage()+1}} to {{ $categories->currentpage()*(($categories->perpage() < $categories->total()) ? $categories->perpage(): $categories->total())}} of {{ $categories->total()}} entries</span>
                            </div>
                          <div class="col-sm-6 text-right">
                             {{ $categories->links() }}
                          </div>
                        </div>
                    </div>
          </div>
            <!-- /.box-body -->
          </div>


    </section>

@endsection