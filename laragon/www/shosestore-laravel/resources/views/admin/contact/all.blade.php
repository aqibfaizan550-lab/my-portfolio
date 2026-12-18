@extends('admin.master')
@section('page-title')
All contact
@endsection
@section('main-content')
        <div class="page-content">
    <div class="content">
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
            <h2>Manage contact</h2>
        </div>
        <!-- END PAGE TITLE -->
        <!-- BEGIN PlACE PAGE CONTENT HERE -->
        <div class="col-md-14">
            <div class="grid simple ">
                <div class="grid-body no-border">
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <a href="#" id="activeAll" class="btn btn-primary tip" data-toggle="tooltip" title="Active Selected"><i class="fa fa-eye"></i></a>
                            <a href="#" id="deactiveAll" class="btn btn-primary tip" data-toggle="tooltip" title="Deactive Selected"><i class="fa fa-eye-slash"></i></a>
                            <a href="#" id="deleteAll" class="btn btn-primary tip" data-toggle="tooltip" title="Delete Selected"><i class="fa fa-trash"></i></a>
                            <a href="{{Route('contact.add')}}" class="btn btn-primary tip" data-toggle="tooltip" title="Create"><i class="fa fa-plus"></i></a>
                        </div>
                    </div>
                        
                    <br>
                       <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width:1%">
                                    <div class="checkbox check-default">
                                        <input id="checkbox" type="checkbox" value="1" class="checkall">
                                        <label for="checkbox"></label>
                                    </div>
                                </th>
                                <th style="width:25%">email</th>
                                <th style="width:25%">number</th>
                                <th style="width:30%" style="white-space: nowrap;">location</th>
                                <th style="width:20%">Manage</th>
                            </tr>
                        </thead>
                        @forelse($contacts as $contact)
                        <tbody>
                            <tr>
                                <td>
                                    <div class="checkbox check-default">
                                        <input id="checkbox" type="checkbox" value="1" class="checkall">
                                        <label for="checkbox"></label>
                                    </div>
                                </td>
                                <td>{{Str::limit($contact->email)}}</td>
                                <td>{{Str::limit($contact->number)}}</td>
                                <td>{{Str::limit($contact->location)}}</td>
                                <td>
                                    <a href="{{ Route('contact.edit', $contact->id) }}" class="label label-info"> <i class="fa fa-edit"></i></a>
                                    <a href="{{ Route('contact.delete', $contact->id) }}" class="label label-important "> <i class="fa fa-trash-o"></i></a>
                                </td>
                            </tr>
                        </tbody>
                        @empty

                        <div class="label label-danger">
                            No Record Found
                        </div>
                        @endforelse
                    </table>
                </div>
            </div>
        </div>
        <!-- END PLACE PAGE CONTENT HERE -->
    </div>
</div>
@endsection