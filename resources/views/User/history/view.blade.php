@extends('User.base')
@section('content')
    <div class="container" style="margin-top: 30px">
       
     	<!--begin::Layout-->
         <div class="flex-row-fluid ml-lg-8">
            <!--begin::Section-->
            <div class="card card-custom gutter-b">
                <!--begin::Header-->
                <div class="card-header flex-wrap border-0 pt-6 pb-0">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label font-weight-bolder font-size-h3 text-dark">Order History</span>
                    </h3>
                   
                </div>
                <!--end::Header-->
                <div class="card-body">
                    <!--begin::Shopping Cart-->
                    {{-- <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-center">Qty</th>
                                <th class="text-right">Price</th>
                                <th class="text-right">Discount</th>
                                <th class="text-right">Sub Total</th>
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
                                 <td class="text-center align-middle">
                                    <span class="mr-2 font-weight-bolder">{{ $item->quantity }}</span>
                                </td>
                                 <td class="text-center align-middle">
                                    <span class="mr-2 font-weight-bolder">{{ $item->quantity }}</span>
                                </td>
                            </tr>
                            @endforeach
                           
                            
                        
                            <tr>
                            
                                <td class="font-weight-bolder font-size-h4 "></td>
                                <td class="font-weight-bolder font-size-h4 ">Total Price</td>
                                <td class="text-right align-middle font-weight-bolder font-size-h4" style="color: green">${{$order->total_price}}</td>
                            </tr>
                        
                            <tr>
                            
                                <td class="font-weight-bolder font-size-h4 "></td>
                                <td class="font-weight-bolder font-size-h4 ">Payment status</td>
                               @if ($order->payment_status == 0)
                               <td class="text-right align-middle font-weight-bolder font-size-h4" style="color: red">Pending</td>
                               @else
                               <td class="text-right align-middle font-weight-bolder font-size-h4" style="color: green">Comleted</td>
                               @endif
                            </tr>
                        </tbody>
                    </table> --}}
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
                    <!--end::Shopping Cart-->
                </div>
            </div>
            <!--end::Section-->
           
     
        </div>
        <!--end::Layout-->
    </div>
    
@endsection('content')
