@extends('User.base')
@section('content')
<div class="container">
    <form action="{{route('order.conform')}}" method="post">
        @csrf
        <div class="d-flex flex-row">
            <div class="flex-column offcanvas-mobile w-300px w-xl-325px" id="kt_profile_aside">
                <div class="card card-custom ">
                    <div class="card-header border-0 pt-5">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark">Select you Address</span>
                        </h3>
                        <div class="card-toolbar">
                            <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Quick actions" data-placement="left">
                        
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-4">
                        <div>
                            @foreach ($userAddresses as $key => $address)
                            <div class="d-flex align-items-center mb-8">
                               
                                <div style="align-items: center; margin:10px">
                                    <input class="form-check-input" type="radio" name="address_id" value="{{$address->id}}" id="flexRadioDefault{{$key}}" {{$key === 0 ? 'checked' : ''}}>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="text-muted font-weight-bold font-size-sm pb-4">{{$address->address1}}</span>
                                    <span class="text-muted font-weight-bold font-size-sm pb-4">{{$address->postcode}}</span>
                                    <span class="text-muted font-weight-bold font-size-sm pb-4">{{$address->city}}</span>
                                    <span class="text-muted font-weight-bold font-size-sm pb-4">{{$address->state}}</span>
                                </div>
                            </div>
                        @endforeach
                        
                        </div>
                    </div>
                </div>
        
            </div>
            <div class="flex-row-fluid ml-lg-8">
                <div class="card card-custom gutter-b">
                    <div class="card-header flex-wrap border-0 pt-6 pb-0">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder font-size-h3 text-dark">My Pre Checkout</span>
                        </h3>
                    
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-right">Price</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($order->getOrderItems as $item)
                                    <tr>
                                        <td class="d-flex align-items-center font-weight-bolder">
                                            <div class="symbol symbol-60 flex-shrink-0 mr-4 bg-light">
                                                @php
                                                    $product = App\Models\Product::find($item->product_id);
                                                    $imageUrl = $product ? asset('images/' . $product->image) : ''; // Fetch image URL
                                                @endphp
                                                <div class="symbol-label" style="background-image: url('{{ $imageUrl}}')"></div>
                                            </div>
                                            <a href="#" class="text-dark text-hover-primary">{{ $product->title }}</a>
                                        </td>
                                        <td class="text-center align-middle">
                                            <span class="mr-2 font-weight-bolder">{{ $item->quantity }}</span>
                                        </td>
                                        <td class="text-right align-middle font-weight-bolder font-size-h5">${{ $item->sub_total }}</td>
                                    </tr>
                                    @endforeach
                                   
                                    
                                
                                    <tr>
                                    
                                        <td class="font-weight-bolder font-size-h4 "></td>
                                        <td class="font-weight-bolder font-size-h4 ">Total Price</td>
                                        <td class="text-right align-middle font-weight-bolder font-size-h4" style="color: green">${{$order->total_price}}</td>
                                    </tr>
                                
                                    <tr>
                                        <td colspan="2" class="border-0 pt-10">
                                    <input type="hidden" value="{{$order->id}}" name="order_number">
                                        </td>
                                        <td colspan="2" class="border-0 text-right pt-10">

                                            <input type="submit" class="btn btn-success font-weight-bolder px-8" value="Proceed to Checkout">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            
            </div>
        </div>
    </form>
</div>
@endsection
