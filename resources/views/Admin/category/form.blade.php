@extends('Admin.base')
@section('content')
<div class="container">
    <div class="card card-custom">
        <div class="card-body">
            <form class="form" id="kt_form" method="POST" action="{{ route('category.admin.save.new') }}"
                enctype="multipart/form-data">
                @csrf
                <div class="tab-content">
                    <div class="tab-pane show active px-7" id="kt_user_edit_tab_1" role="tabpanel">
                        <div class="row">
                            <div class="col-xl-2"></div>
                            <div class="col-xl-7 my-2">
                                <div class="row">
                                    <label class="col-3"></label>
                                    <div class="col-9">

                                        @if (isset($category->id))
                                       
                                        <input type="hidden" name="category_id" value="{{$category->id}}">
                                        <h6 class="text-dark font-weight-bold mb-10">Edit a Category</h6>
                                            
                                        @else 
                                        <h6 class="text-dark font-weight-bold mb-10">Add New Category</h6>

                                        @endif
                                    </div>
                                </div>

                               

                                <div class="form-group row">
                                    <label class="col-form-label col-3 text-lg-right text-left">Title</label>
                                    <div class="col-9">
                                        <input class="form-control form-control-lg form-control-solid" type="text"
                                            name="title" placeholder="Categoty name" value="{{isset($category->title) ?$category->title :'' }}" />
                                            @if ($errors->has('title'))
                                            <span class="text-danger">{{ $errors->first('title') }}</span>
                                            @endif
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-3 text-lg-right text-left">Description</label>
                                    <div class="col-9">
                                        <textarea class="form-control form-control-lg form-control-solid" 
                                            name="description" placeholder="Enter Description" >{{isset($category->description) ? $category->description :'' }}</textarea>
                                    </div>
                                </div>

                               


                                <button type="submit" class="btn btn-success font-weight-bolder px-9 py-4">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <a href="{{ route('category.admin.list.page') }}">
                <button type="button" id="prev-step"
                    class="btn btn-light-primary font-weight-bolder px-9 py-4" data-wizard-type="action-prev">Back</button>
            </a>
        </div>
    </div>
</div>
@endsection
