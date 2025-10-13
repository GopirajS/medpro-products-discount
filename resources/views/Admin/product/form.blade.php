@extends('Admin.base')
@section('content')
    <div class="container">
        <div class="card card-custom">
            <div class="card-body">
                <form class="form" id="kt_form" method="POST" action="{{ route('product.admin.save.new') }}"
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

                                            @if (isset($Product->id))
                                                <h6 class="text-dark font-weight-bold mb-10">Edit a Product</h6>
                                            @else
                                                <h6 class="text-dark font-weight-bold mb-10">Add New Product</h6>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-form-label col-3 text-lg-right text-left">Avatar</label>
                                        <div class="col-9">
                                            <div class="image-input image-input-empty image-input-outline"
                                                id="kt_user_edit_avatar"
                                                style="background-image: url({{ isset($Product->image) ? asset('images/' . $Product->image) : asset('Admin/assets/media/users/blank.png') }})">
                                                <div class="image-input-wrapper"></div>
                                                <label
                                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                    data-action="change" data-toggle="tooltip" title=""
                                                    data-original-title="Change avatar">
                                                    <i class="fa fa-pen icon-sm text-muted"></i>
                                                    <input type="file" name="product_avatar"
                                                        accept=".png, .jpg, .jpeg" />
                                                    <input type="hidden" name="product_avatar_remove" />
                                                </label>
                                                <span
                                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                    data-action="cancel" data-toggle="tooltip" title="Cancel avatar">
                                                    <i class="ki ki-bold-close icon-xs text-muted"></i>
                                                </span>
                                                <span
                                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                    data-action="remove" data-toggle="tooltip" title="Remove avatar">
                                                    <i class="ki ki-bold-close icon-xs text-muted"></i>
                                                </span>

                                            </div>
                                            @if ($errors->has('product_avatar'))
                                                <span class="text-danger">{{ $errors->first('product_avatar') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-form-label col-3 text-lg-right text-left">Name</label>
                                        <div class="col-9">
                                            <input class="form-control form-control-lg form-control-solid" type="text"
                                                name="title" placeholder="Product name"
                                                value="{{ isset($Product->title) ? $Product->title : '' }}" />
                                            @if ($errors->has('title'))
                                                <span class="text-danger">{{ $errors->first('title') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-form-label col-3 text-lg-right text-left">Category</label>
                                        <div class="col-9">
                                            <select name="category" class="form-control form-control-lg form-control-solid">
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->title }}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('category'))
                                                <span class="text-danger">{{ $errors->first('category') }}</span>
                                            @endif


                                        </div>

                                    </div>

                                    <div class="form-group row">
                                        <label class="col-form-label col-3 text-lg-right text-left">MRP</label>
                                        <div class="col-9">
                                            <input class="form-control form-control-lg form-control-solid" type="text"
                                                name="mrp" placeholder="Enter MRP"
                                                value="{{ isset($Product->max_sale_price) ? $Product->max_sale_price : '' }}" />
                                            @if ($errors->has('mrp'))
                                                <span class="text-danger">{{ $errors->first('mrp') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-form-label col-3 text-lg-right text-left">Discount</label>
                                        <div class="col-9 d-flex align-items-center gap-4">
                                            <div class="form-check form-switch form-check-custom form-check-solid">
                                                <input class="form-check-input" type="checkbox" name="discount_toggle"
                                                    id="discount_toggle" />
                                                <label class="form-check-label" for="discount_toggle">
                                                    Active
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row discount-type-section" style="display: none;">
                                        <label class="col-form-label col-3 text-lg-right text-left">Discount Type</label>
                                        <div class="col-9">
                                            <select name="discount_type" id="discount_type"
                                                class="form-control form-control-lg form-control-solid">
                                                <option value="">Select Discount Type</option>
                                                <option value="amount">Amount Based Discount</option>
                                                <option value="percentage">Percentage Based Discount</option>
                                            </select>
                                            @if ($errors->has('discount_type'))
                                                <span class="text-danger">{{ $errors->first('discount_type') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row discount-amount-section" style="display: none;">
                                        <label class="col-form-label col-3 text-lg-right text-left">Discount Amount</label>
                                        <div class="col-9">
                                            <input class="form-control form-control-lg form-control-solid" type="text"
                                                name="discount_amount" placeholder="Enter Amount" />
                                        </div>
                                    </div>

                                    <div class="form-group row discount-percentage-section" style="display: none;">
                                        <label class="col-form-label col-3 text-lg-right text-left">Discount
                                            Percentage</label>
                                        <div class="col-9">
                                            <input class="form-control form-control-lg form-control-solid" type="text"
                                                name="discount_percentage" placeholder="Enter Percentage" />
                                        </div>
                                    </div>




                                    <button type="submit"
                                        class="btn btn-success font-weight-bolder px-9 py-4">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <a href="{{ route('product.admin.list.page') }}">
                    <button type="button" id="prev-step" class="btn btn-light-primary font-weight-bolder px-9 py-4"
                        data-wizard-type="action-prev">Back</button>
                </a>
            </div>
        </div>
    </div>


<script>
$(document).ready(function() {

    // Toggle Discount Type visibility when Discount switch is changed
    $('#discount_toggle').on('change', function() {
        if ($(this).is(':checked')) {
            $('.discount-type-section').slideDown();
        } else {
            // Hide all sections and reset values
            $('.discount-type-section, .discount-amount-section, .discount-percentage-section').slideUp();
            $('#discount_type').val('');
            $('input[name="discount_amount"]').val('');
            $('input[name="discount_percentage"]').val('');
        }
    });

    // Show corresponding input field based on Discount Type selection
    $('#discount_type').on('change', function() {
        const type = $(this).val();

        // Hide both fields initially
        $('.discount-amount-section, .discount-percentage-section').hide();
        $('input[name="discount_amount"], input[name="discount_percentage"]').val('');

        if (type === 'amount') {
            $('.discount-amount-section').slideDown();
        } else if (type === 'percentage') {
            $('.discount-percentage-section').slideDown();
        }
    });

});
</script>

@endsection
