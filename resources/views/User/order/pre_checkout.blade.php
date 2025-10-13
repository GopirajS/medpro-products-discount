@extends('User.base')
@section('content')
    <div class="container">
        <form action="{{ route('order.conform') }}" method="post">
            @csrf
            <input type="hidden" value="{{$order->id}}" name="order_number">
            <div class="d-flex flex-row">
                <div class="flex-column offcanvas-mobile w-300px w-xl-325px" id="kt_profile_aside">
                <div class="card card-custom ">
                    <div class="card-header border-0 pt-5">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark">Select you Address</span>
                        </h3>
                        <div class="card-toolbar">
                            <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Quick actions"
                                data-placement="left">

                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-4">
                        <div>
                            @foreach ($userAddresses as $key => $address)
                                <div class="d-flex align-items-center mb-8">

                                    <div style="align-items: center; margin:10px">
                                        <input class="form-check-input" type="radio" name="address_id"
                                            value="{{ $address->id }}" id="flexRadioDefault{{ $key }}"
                                            {{ $key === 0 ? 'checked' : '' }}>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <span
                                            class="text-muted font-weight-bold font-size-sm pb-4">{{ $address->address1 }}</span>
                                        <span
                                            class="text-muted font-weight-bold font-size-sm pb-4">{{ $address->postcode }}</span>
                                        <span
                                            class="text-muted font-weight-bold font-size-sm pb-4">{{ $address->city }}</span>
                                        <span
                                            class="text-muted font-weight-bold font-size-sm pb-4">{{ $address->state }}</span>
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
                                <table class="table table-bordered table-hover">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Product</th>
                                            <th class="text-center">Qty</th>
                                            <th class="text-right">MRP</th>
                                            <th class="text-right">Discount</th>
                                            <th class="text-right">Sub Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $grandTotal = 0;
                                        @endphp

                                        @foreach ($order->getOrderItems as $item)
                                            @php
                                                $product = App\Models\Product::find($item->product_id);
                                                $imageUrl = $product ? asset('images/' . $product->image) : '';

                                             
                                                $subTotal = $item->sub_total;
                                                $grandTotal += $subTotal;
                                            @endphp

                                            <tr>
                                                <!-- Product Info -->
                                                <td class="d-flex align-items-center font-weight-bolder">
                                                    <div class="symbol symbol-60 flex-shrink-0 mr-4 bg-light">
                                                        <div class="symbol-label"
                                                            style="background-image: url('{{ $imageUrl }}')"></div>
                                                    </div>
                                                    <a href="#"
                                                        class="text-dark text-hover-primary">{{ $product->title ?? 'N/A' }}</a>
                                                </td>

                                                <!-- Quantity -->
                                                <td class="text-center align-middle">{{ $item->quantity }}</td>

                                                <!-- MRP -->
                                                <td class="text-right align-middle">{{ $product->max_sale_price }}</td>

                                                <!-- Discount -->
                                                <td class="text-right align-middle">
                                                    @if ($product && $product->discount == 1)
                                                        @if ($product->discount_type == 'amount')
                                                            ${{ number_format($product->discount_amount, 2) }}
                                                        @elseif($product->discount_type == 'percentage')
                                                            {{ $product->discount_amount }}%
                                                        @endif
                                                    @else
                                                        -
                                                    @endif
                                                </td>

                                                <!-- Sub Total -->
                                                <td class="text-right align-middle font-weight-bolder">
                                                    {{$item->sub_total}}
                                                </td>
                                            </tr>
                                        @endforeach

                                        <!-- Grand Total -->
                                        <tr class="font-weight-bolder font-size-h4 text-right" style="color: green;">
                                            <td colspan="4">Total</td>
                                            <td>${{ number_format($grandTotal, 2) }}</td>
                                        </tr>
                                         

                                        
                                    </tbody>
                                   
                                </table>
                                 <tr class="font-weight-bolder font-size-h4 text-right" style="color: green;">
                                          <input type="submit" class="btn btn-success font-weight-bolder px-8"
                                                    value="Proceed to Checkout">
                                        </tr>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

            
        </form>
    </div>
@endsection
