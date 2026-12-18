@extends('admin.Backend_layout.master')

@section('page_title')
 Manage Media
@endsection

@section('breadcrumb')

  <li><a href="#"><i class="fa fa-film"></i> Media </a></li>
  <li><strong>Manage Media</strong></li>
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
                    <a href="{{ Route('media.create') }}" class="btn btn-default btn-xm"><i class="fa fa-plus"></i></a>
              </h3>
              <div class="box-tools">
                <form method="GET" action="/admin/media">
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
                @if ( $medias )
                <thead style="background-color: #F8F8F8;">
                  <tr>
                    <th width="4%"><input type="checkbox" name="" id="checkAll"></th>
                    <th width="20%">Title</th>
                    <th width="20%">Media Type</th>
                    <th width="20%">Meida Image</th>
                    <th width="10%">Status</th>
                    <th width="10%">Manage</th>
                  </tr>
                </thead>
                <tr>
                  @foreach ( $medias as $media )
                  <td><input type="checkbox" name="" id="" class="checkSingle"></td>
                  <td>{{ $media->title }}</td>
                  <td>{{ $media->media_type }}</td>
                  <td>@if( $media->media_img == 'No image found' )
                    <img src="/uploads/no-img.png" width="100" height="100" class="img-thumbnail" alt="No Image Found">
                    @else
                    <img src="/uploads/{{ $media->media_img }}" width="100" height="100" class="img-thumbnail" alt="{{ $media->title }}">
                    @endif
                  </td>
                  <td>
                    @if( $media->status == 'DEACTIVE' )
                    <a href="{{ Route('media.status', $media->id) }}" class="btn btn-danger btn-sm"><i class="fa fa-thumbs-down"></i></a>
                    @else
                    <a href="{{ Route('media.status', $media->id) }}" class="btn btn-info btn-sm"><i class="fa fa-thumbs-up"></i></a>
                    @endif
                  </td>
                  <td>
                      <a href="{{ Route('media.edit', $media->id) }}" class="btn btn-info btn-flat btn-sm"> <i class="fa fa-edit"></i></a>
                      <a href="{{ Route('media.delete', $media->id) }}" onclick="return confirm('Are You Sure You Want to Delete This')" class="btn btn-danger btn-flat btn-sm"> <i class="fa fa-trash-o"></i></a>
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
                                    Showing {{($medias->currentpage()-1)*$medias->perpage()+1}} to {{ $medias->currentpage()*(($medias->perpage() < $medias->total()) ? $medias->perpage(): $medias->total())}} of {{ $medias->total()}} entries</span>
                            </div>
                          <div class="col-sm-6 text-right">
                              {{ $medias->links() }}
                          </div>
                        </div>
                    </div>
                    @else
              <div class="alert alert-danger"> No Media Found</div>
                @endif
        
          </div>
          
            <!-- /.box-body -->
          </div>


    </section>
@endsection