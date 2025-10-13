@extends('Admin.base')
@section('content')
<div class="container">
    <div class="card card-custom">
        <div class="card-body">
            <form class="form" id="kt_form" method="POST" action="{{ route('product.admin.update') }}"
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

                                       
                                        <h6 class="text-dark font-weight-bold mb-10">Edit  Catego</h6>

                                        
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-3 text-lg-right text-left">Name</label>
                                    <div class="col-9">
                                        <input class="form-control form-control-lg form-control-solid" type="text"
                                            name="title" placeholder="Product name" value="{{$category->title }}" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-3 text-lg-right text-left">MRP</label>
                                    <div class="col-9">
                                        <input class="form-control form-control-lg form-control-solid" type="text"
                                            name="description" placeholder="Enter MRP"  value="{{isset($category->description) ?$category->description :'' }}" />
                                    </div>
                                </div>

                               

                              
                                <input type="hidden" name="product_id" value="{{$category->id}}">
                        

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
