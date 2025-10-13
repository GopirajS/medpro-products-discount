@extends('Admin.base')
{{-- {{dd($products)}} --}}
@section('content')
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container">
            <div class="card card-custom">
                <div class="card-body p-0">
                    <!--begin: Wizard-->
                    <div class="wizard wizard-3" id="kt_wizard_v3" data-wizard-state="step-first" data-wizard-clickable="true">
                        <!--begin: Wizard Nav-->
                        <div class="wizard-nav">
                            <div class="wizard-steps px-8 py-8 px-lg-15 py-lg-3">
                                <!--begin::Wizard Step 1 Nav-->
                                <div class="wizard-step" data-wizard-type="step" data-wizard-state="current">
                                    <div class="wizard-label">
                                        <h3 class="wizard-title">
                                            <span>1.</span>User Menu
                                        </h3>
                                        <div class="wizard-bar"></div>
                                    </div>
                                </div>
                                <!--end::Wizard Step 1 Nav-->
                                <!--begin::Wizard Step 2 Nav-->
                                <div class="wizard-step" data-wizard-type="step">
                                    <div class="wizard-label">
                                        <h3 class="wizard-title">
                                            <span>2.</span>Order Details
                                        </h3>
                                        <div class="wizard-bar"></div>
                                    </div>
                                </div>
                                <!--end::Wizard Step 2 Nav-->
                                <!--begin::Wizard Step 3 Nav-->
                                <div class="wizard-step" data-wizard-type="step">
                                    <div class="wizard-label">
                                        <h3 class="wizard-title">
                                            <span>3.</span>Select Services
                                        </h3>
                                        <div class="wizard-bar"></div>
                                    </div>
                                </div>
                                <!--end::Wizard Step 3 Nav-->
                                <!--begin::Wizard Step 4 Nav-->
                                <div class="wizard-step" data-wizard-type="step">
                                    <div class="wizard-label">
                                        <h3 class="wizard-title">
                                            <span>4.</span>Delivery Address
                                        </h3>
                                        <div class="wizard-bar"></div>
                                    </div>
                                </div>
                                <!--end::Wizard Step 4 Nav-->
                            </div>
                        </div>
                        <!--end: Wizard Nav-->
                        <!--begin: Wizard Body-->
                        <div class="row justify-content-center py-10 px-8 py-lg-12 px-lg-10">
                            <div class="col-xl-12 ">
                                <!--begin: Wizard Form-->
                                <div class="form" id="kt_form">
                                    <!--begin: Wizard Step 1-->
                                    <div class="" data-wizard-type="step-content" data-wizard-state="current">
                                        
                                         
                                                <!--begin::Layout-->


                                                    <!--begin::Advance Table Widget 10-->
                                                        <!--begin::Header-->
                                                        <div class="card-header border-0 py-5">
                                                            <h3 class="card-title align-items-start flex-column">
                                                                <span
                                                                    class="card-label font-weight-bolder text-dark">User Product
                                                                    List</span>
                                                            </h3>
                                                          
                                                        </div>
                                                        <!--end::Header-->
                                                        <!--begin::Body-->
                                                        <div class="card-body py-0">
                                                            <!--begin::Table-->
                                                            <div class="table-responsive">
                                                                <table class="table table-head-custom table-vertical-center"
                                                                    id="kt_advance_table_widget_4">
                                                                    <thead>
                                                                        <tr class="text-left">

                                                                            <th class="pl-0" style="min-width: 120px">
                                                                                Image</th>
                                                                            <th style="min-width: 110px">Name</th>

                                                                            <th style="min-width: 120px">MRP</th>
                                                                            <th style="min-width: 120px">Sale Price</th>
                                                                            <th style="min-width: 120px">Ventore Price</th>
                                                                            <th style="min-width: 120px">Status</th>
                                                                            <th class="pr-0 text-right"
                                                                                style="min-width: 160px">Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                                                            
                                                                        @foreach ($products as $product)
                                                                            <tr>
                                    
                                                                                <td class="pl-0">
                                    
                                                                                    <span class="symbol symbol-35 mr-3 mt-1">
                                                                                        <span class="symbol-label"
                                                                                            style="background-image: url('{{ asset('images/' . $product->image) }}')"></span>
                                                                                    </span>
                                                                                </td>
                                                                                <td>
                                                                                    <span
                                                                                        class="text-dark-75 font-weight-bolder d-block font-size-lg">{{ $product->title }}</span>
                                    
                                                                                </td>
                                    
                                                                                <td>
                                                                                    <span
                                                                                        class="text-dark-75 font-weight-bolder d-block font-size-lg">{{ $product->max_sale_price }}</span>
                                                                                </td>

                                                                                <td>
                                                                                    <span
                                                                                        class="text-dark-75 font-weight-bolder d-block font-size-lg">{{ $product->userMenuForUser->sale_price }}</span>
                                                                                </td>
                                                                                {{-- <td>
                                                                                    <span
                                                                                        class="text-dark-75 font-weight-bolder d-block font-size-lg">{{ $product->vendor_menu->vendor_price }}</span>
                                                                                </td> --}}
                                                                                <td>
                                                                                    <span
                                                                                        class="label label-lg label-light-primary label-inline">Approved</span>
                                                                                </td>
                                                                                <td class="pr-0 text-right">
                                    
                                                                                    <a href="{{ route('users.admin.edit.product.sale.price', ['productId' => $product->id,'userId'=> $user->id]) }}"
                                                                                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3">
                                                                                        <span class="svg-icon svg-icon-md svg-icon-primary">
                                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                                                                height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                                <g stroke="none" stroke-width="1" fill="none"
                                                                                                    fill-rule="evenodd">
                                                                                                    <rect x="0" y="0" width="24"
                                                                                                        height="24" />
                                                                                                    <path
                                                                                                        d="M12.2674799,18.2323597 L12.0084872,5.45852451 C12.0004303,5.06114792 12.1504154,4.6768183 12.4255037,4.38993949 L15.0030167,1.70195304 L17.5910752,4.40093695 C17.8599071,4.6812911 18.0095067,5.05499603 18.0083938,5.44341307 L17.9718262,18.2062508 C17.9694575,19.0329966 17.2985816,19.701953 16.4718324,19.701953 L13.7671717,19.701953 C12.9505952,19.701953 12.2840328,19.0487684 12.2674799,18.2323597 Z"
                                                                                                        fill="#000000" fill-rule="nonzero"
                                                                                                        transform="translate(14.701953, 10.701953) rotate(-135.000000) translate(-14.701953, -10.701953)" />
                                                                                                    <path
                                                                                                        d="M12.9,2 C13.4522847,2 13.9,2.44771525 13.9,3 C13.9,3.55228475 13.4522847,4 12.9,4 L6,4 C4.8954305,4 4,4.8954305 4,6 L4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 L2,6 C2,3.790861 3.790861,2 6,2 L12.9,2 Z"
                                                                                                        fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                                                                                </g>
                                                                                            </svg>
                                                                                        </span>
                                                                                    </a>
                                                                                    
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach


                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                    </div>
                                    <!--end: Wizard Step 1-->
                                    <!--begin: Wizard Step 2-->
                                    <div class="pb-5" data-wizard-type="step-content">
                                        {{-- <h4 class="mb-10 font-weight-bold text-dark">Enter the Details of your Delivery</h4> --}}
                                        <!--begin::Input-->
       
                                            <div class="card card-custom" >
                                                <div class="card-header border-0 py-5">
                                                    <h3 class="card-title align-items-start flex-column">
                                                        <span class="card-label font-weight-bolder text-dark">Order History</span>
                                                    </h3>
                                                    
                                                </div>
                                                <div class="card-body py-0">
                                                    <div class="table-responsive">
                                                        <table class="table table-head-custom table-vertical-center" id="kt_advance_table_widget_4">
                                                            <thead>
                                                                <tr class="text-left">
                                                                    
                                                                    <th class="pl-0" style="min-width: 120px">Order id</th>
                                                                    <th style="min-width: 110px">Total Price</th>
                                                                    <th style="min-width: 110px">User id</th>
                                                                   
                                                                    <th style="min-width: 120px">Item count</th>
                                                                    <th style="min-width: 120px">Payment Status</th>
                                                                    <th style="min-width: 120px">Create at</th>
                                                                    <th class="pr-0 text-right" style="min-width: 160px">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                    
                                                                @foreach ($UserOrderHisorty as $order)
                                                                {{-- {{dd($order)}} --}}
                                                                <tr>
                                                                    <td class="pl-0">
                                                                        <a href="#"
                                                                            class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">{{$order->id}}</a>
                                                                    </td>
                                                                    <td>
                                                                        <span class="text-dark-75 font-weight-bolder d-block font-size-lg">{{$order->total_price}}</span>
                                                                        {{-- <span class="text-muted font-weight-bold">Code: BR</span> --}}
                                                                    </td>
                                                                    <td>
                                    
                                                                        <a href="">
                                                                            <span class="text-dark-75 font-weight-bolder d-block font-size-lg">{{$order->user_id}}</span>    
                                                                        </a>                              
                                                                    </td>
                                                                    <td>
                                                                        <span class="text-dark-75 font-weight-bolder d-block font-size-lg">{{$order->items_count}}</span>
                                                                        {{-- <span class="text-muted font-weight-bold">{{$order->items_count}}</span> --}}
                                                                    </td>
                                                                    <td>
                                                                       @if ($order->payment_status == 0)
                                                                       <span class="label label-lg label-light-primary label-inline"> Pending </span>
                                                                       @else
                                                                       <span class="label label-lg label-light-success label-inline">Completed </span>
                                    
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        <span class="text-dark-75 font-weight-bolder d-block font-size-lg">{{$order->created_at}}</span>
                                                                    </td>
                                                                    <td class="pr-0 text-right">
                                                                        <a href="{{route('users.admin.order.invoice.page',['orderId'=>$order->id])}}" class="btn btn-icon btn-light btn-hover-primary btn-sm">
                                                                            <span class="svg-icon svg-icon-md svg-icon-primary">
                                                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                                    width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                        <rect x="0" y="0" width="24" height="24" />
                                                                                        <path
                                                                                            d="M7,3 L17,3 C19.209139,3 21,4.790861 21,7 C21,9.209139 19.209139,11 17,11 L7,11 C4.790861,11 3,9.209139 3,7 C3,4.790861 4.790861,3 7,3 Z M7,9 C8.1045695,9 9,8.1045695 9,7 C9,5.8954305 8.1045695,5 7,5 C5.8954305,5 5,5.8954305 5,7 C5,8.1045695 5.8954305,9 7,9 Z"
                                                                                            fill="#000000" />
                                                                                        <path
                                                                                            d="M7,13 L17,13 C19.209139,13 21,14.790861 21,17 C21,19.209139 19.209139,21 17,21 L7,21 C4.790861,21 3,19.209139 3,17 C3,14.790861 4.790861,13 7,13 Z M17,19 C18.1045695,19 19,18.1045695 19,17 C19,15.8954305 18.1045695,15 17,15 C15.8954305,15 15,15.8954305 15,17 C15,18.1045695 15.8954305,19 17,19 Z"
                                                                                            fill="#000000" opacity="0.3" />
                                                                                    </g>
                                                                                </svg>
                                                                            </span>
                                                                        </a>
                                                                        <a href="{{route('users.admin.order.edit.page',['orderId' => $order->id])}}" class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3">
                                                                            <span class="svg-icon svg-icon-md svg-icon-primary">
                                                                                <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Write.svg-->
                                                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                        <rect x="0" y="0" width="24" height="24" />
                                                                                        <path d="M12.2674799,18.2323597 L12.0084872,5.45852451 C12.0004303,5.06114792 12.1504154,4.6768183 12.4255037,4.38993949 L15.0030167,1.70195304 L17.5910752,4.40093695 C17.8599071,4.6812911 18.0095067,5.05499603 18.0083938,5.44341307 L17.9718262,18.2062508 C17.9694575,19.0329966 17.2985816,19.701953 16.4718324,19.701953 L13.7671717,19.701953 C12.9505952,19.701953 12.2840328,19.0487684 12.2674799,18.2323597 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.701953, 10.701953) rotate(-135.000000) translate(-14.701953, -10.701953)" />
                                                                                        <path d="M12.9,2 C13.4522847,2 13.9,2.44771525 13.9,3 C13.9,3.55228475 13.4522847,4 12.9,4 L6,4 C4.8954305,4 4,4.8954305 4,6 L4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 L2,6 C2,3.790861 3.790861,2 6,2 L12.9,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                                                                    </g>
                                                                                </svg>
                                                                                <!--end::Svg Icon-->
                                                                            </span>
                                                                        </a>
                                                                        
                                                                       
                                                                    </td>
                                                                </tr>
                                                                @endforeach
                                                                
                                                               
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                    </div>
                                    <!--end: Wizard Step 2-->
                                    <!--begin: Wizard Step 3-->
                                    <div class="pb-5" data-wizard-type="step-content">
                                        <h4 class="mb-10 font-weight-bold text-dark">Select your Services</h4>
                                        <!--begin::Select-->
                                        <div class="form-group">
                                            <label>Delivery Type</label>
                                            <select name="delivery" class="form-control">
                                                <option value="">Select a Service Type Option</option>
                                                <option value="overnight" selected="selected">Overnight Delivery (within
                                                    48 hours)</option>
                                                <option value="express">Express Delivery (within 5 working days)</option>
                                                <option value="basic">Basic Delivery (within 5 - 10 working days)</option>
                                            </select>
                                        </div>
                                        <!--end::Select-->
                                        <!--begin::Select-->
                                        <div class="form-group">
                                            <label>Packaging Type</label>
                                            <select name="packaging" class="form-control">
                                                <option value="">Select a Packaging Type Option</option>
                                                <option value="regular" selected="selected">Regular Packaging</option>
                                                <option value="oversized">Oversized Packaging</option>
                                                <option value="fragile">Fragile Packaging</option>
                                                <option value="frozen">Frozen Packaging</option>
                                            </select>
                                        </div>
                                        <!--end::Select-->
                                        <!--begin::Select-->
                                        <div class="form-group">
                                            <label>Preferred Delivery Window</label>
                                            <select name="preferreddelivery" class="form-control">
                                                <option value="">Select a Preferred Delivery Option</option>
                                                <option value="morning" selected="selected">Morning Delivery (8:00AM -
                                                    11:00AM)</option>
                                                <option value="afternoon">Afternoon Delivery (11:00AM - 3:00PM)</option>
                                                <option value="evening">Evening Delivery (3:00PM - 7:00PM)</option>
                                            </select>
                                        </div>
                                        <!--end::Select-->
                                    </div>
                                    <!--end: Wizard Step 3-->
                                    <!--begin: Wizard Step 4-->
                                    <div class="pb-5" data-wizard-type="step-content">
                                        <h4 class="mb-10 font-weight-bold text-dark">Setup Your Delivery Location</h4>
                                        <div class="my-5">
                                            <!--begin::Input-->
                                            <div class="form-group">
                                                <label>Address Line 1</label>
                                                <input type="text" class="form-control" name="locaddress1"
                                                    placeholder="Address Line 1" value="Address Line 1" />
                                                <span class="form-text text-muted">Please enter your Address.</span>
                                            </div>
                                            <!--end::Input-->
                                            <!--begin::Input-->
                                            <div class="form-group">
                                                <label>Address Line 2</label>
                                                <input type="text" class="form-control" name="locaddress2"
                                                    placeholder="Address Line 2" value="Address Line 2" />
                                                <span class="form-text text-muted">Please enter your Address.</span>
                                            </div>
                                            <!--end::Input-->
                                            <div class="row">
                                                <div class="col-xl-6">
                                                    <!--begin::Input-->
                                                    <div class="form-group">
                                                        <label>Postcode</label>
                                                        <input type="text" class="form-control" name="locpostcode"
                                                            placeholder="Postcode" value="3072" />
                                                        <span class="form-text text-muted">Please enter your
                                                            Postcode.</span>
                                                    </div>
                                                    <!--end::Input-->
                                                </div>
                                                <div class="col-xl-6">
                                                    <!--begin::Input-->
                                                    <div class="form-group">
                                                        <label>City</label>
                                                        <input type="text" class="form-control" name="loccity"
                                                            placeholder="City" value="Preston" />
                                                        <span class="form-text text-muted">Please enter your City.</span>
                                                    </div>
                                                    <!--end::Input-->
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xl-6">
                                                    <!--begin::Input-->
                                                    <div class="form-group">
                                                        <label>State</label>
                                                        <input type="text" class="form-control" name="locstate"
                                                            placeholder="State" value="VIC" />
                                                        <span class="form-text text-muted">Please enter your State.</span>
                                                    </div>
                                                    <!--end::Input-->
                                                </div>
                                                <div class="col-xl-6">
                                                    <!--begin::Select-->
                                                    <div class="form-group">
                                                        <label>Country</label>
                                                        <select name="loccountry" class="form-control">
                                                            
                                                            <option value="UY">Uruguay</option>
                                                            <option value="UZ">Uzbekistan</option>
                                                            <option value="VU">Vanuatu</option>
                                                            <option value="VE">Venezuela, Bolivarian Republic of
                                                            </option>
                                                            <option value="VN">Viet Nam</option>
                                                            <option value="VG">Virgin Islands, British</option>
                                                            <option value="VI">Virgin Islands, U.S.</option>
                                                            <option value="WF">Wallis and Futuna</option>
                                                            <option value="EH">Western Sahara</option>
                                                            <option value="YE">Yemen</option>
                                                            <option value="ZM">Zambia</option>
                                                            <option value="ZW">Zimbabwe</option>
                                                        </select>
                                                    </div>
                                                    <!--end::Select-->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--end: Wizard Step 4-->
                                    <!--begin: Wizard Actions-->
                                    <div class="d-flex justify-content-between border-top mt-5 pt-10">
                                        <div class="mr-2">
                                            <button type="button"
                                                class="btn btn-light-primary font-weight-bolder text-uppercase px-9 py-4"
                                                data-wizard-type="action-prev">Previous</button>
                                        </div>
                                        <div>
                                            <button type="button"
                                                class="btn btn-success font-weight-bolder text-uppercase px-9 py-4"
                                                data-wizard-type="action-submit">Submit</button>
                                            <button type="button"
                                                class="btn btn-primary font-weight-bolder text-uppercase px-9 py-4"
                                                data-wizard-type="action-next">Next</button>
                                        </div>
                                    </div>
                                    <!--end: Wizard Actions-->
                                </div>
                                <!--end: Wizard Form-->
                            </div>
                        </div>
                        <!--end: Wizard Body-->
                    </div>
                    <!--end: Wizard-->
                </div>
            </div>
        </div>
        <!--end::Container-->
    </div>
    <!--end::Entry-->
@endsection
