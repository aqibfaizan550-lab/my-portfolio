@extends('admin.Backend_layout.master')

@section('page_title')
Manage Team
@endsection

@section('breadcrumb')

<li><a href="#"><i class="fa fa-user-plus"></i> Team</a></li>
<li><strong>Manage Team</strong></li>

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
                    <a href="{{ Route('team.create') }}" class="btn btn-default btn-xm"><i class="fa fa-plus"></i></a>
                </h3>
                <div class="box-tools">
                    <form method="GET" action="/admin/team">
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
                    @if( $teams )
                    <thead style="background-color: #F8F8F8;">
                        <tr>
                            <th width="4%"><input type="checkbox" name="" id="checkAll"></th>
                            <th width="20%">Fullname</th>
                            <th width="20%">Designation</th>
                            <th width="20%">Team Image</th>
                            <th width="10%">Status</th>
                            <th width="10%">Manage</th>
                        </tr>
                    </thead>
                    <tr>
                        @foreach( $teams as $team )
                        <td><input type="checkbox" name="" id="" class="checkSingle"></td>
                        <td>{{ $team->fullname }}</td>
                        <td>{{ $team->designation }}</td>
                        <td>@if( $team->team_img == 'No image found' )
                            <img src="/uploads/no-img.png" width="100" height="100" class="img-thumbnail" alt="No Image Found">
                            @else
                            <img src="/uploads/{{ $team->team_img }}" width="100" height="100" class="img-thumbnail" alt="{{ $team->fullname }}">
                            @endif
                        </td>
                        <td>
                            @if( $team->status == 'DEACTIVE' )
                            <a href="{{ Route('team.status', $team->id) }}" class="btn btn-danger btn-sm"><i class="fa fa-thumbs-down"></i></a>
                            @else
                            <a href="{{ Route('team.status', $team->id) }}" class="btn btn-info btn-sm"><i class="fa fa-thumbs-up"></i></a>
                            @endif
                        </td>
                        <td>
                            <a href="{{ Route('team.edit', $team->id) }}" class="btn btn-info btn-flat btn-sm"> <i class="fa fa-edit"></i></a>
                            <a href="{{ Route('team.delete', $team->id ) }}" onclick="return confirm('Are You Sure You Want To Delete This')" class="btn btn-danger btn-flat btn-sm"> <i class="fa fa-trash-o"></i></a>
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
                            Showing {{($teams->currentpage()-1)*$teams->perpage()+1}} to {{ $teams->currentpage()*(($teams->perpage() < $teams->total()) ? $teams->perpage(): $teams->total())}} of {{ $teams->total()}} entries</span>
                    </div>
                    <div class="col-sm-6 text-right">
                        {{ $teams->links() }}
                    </div>
                </div>
            </div>
            @else
            <div class="alert alert-danger">
                No Team's Found.
            </div>
            @endif
        </div>
        <!-- /.box-body -->
</div>
</section>
@endsection