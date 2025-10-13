@extends('Admin.base')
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
                                
                                    <td class="font-weight-bolder font-size-h4 "></td>
                                    <td class="font-weight-bolder font-size-h4 ">Payment status</td>
                                   @if ($order->payment_status == 0)
                                   <td class="text-right align-middle font-weight-bolder font-size-h4" style="color: red">Pending</td>
                                   @else
                                   <td class="text-right align-middle font-weight-bolder font-size-h4" style="color: green">Comleted</td>
                                   @endif
                                </tr>

                               
                            </tbody>
                        </table>
                        <!--end::Shopping Cart-->
                    </div>
                </div>
                <!--end::Section-->
               

                <form action="{{route('users.admin.order.payment.status.page')}}" method="post">
                    @csrf
                    <div class="card card-custom gutter-b">
                        <!--begin::Header-->
                        <div class="card-header flex-wrap border-0 pt-6 pb-0">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label font-weight-bolder font-size-h3 text-dark">Edit Order</span>
                            </h3>
                           
                        </div>
                        <!--end::Header-->
                        <div class="card-body">
                            <!--begin::Shopping Cart-->
                            <table class="table">
                                
                               <tbody>

                                <tr>
                                
                                    <td class="font-weight-bolder font-size-h4 "></td>
                                    <td class="font-weight-bolder font-size-h4 ">Payment Update</td>
                                   
                                   <td class="text-right align-middle font-weight-bolder font-size-h4">
                                    <select name="paymen_status" class="form-select" aria-label="Default select example">
                                       
                                        <option value="0">Pending</option>
                                        <option value="1">Paided</option>
                                      </select>
                                   </td>
                                  
                                </tr>
                               </tbody>
                            </table>
                            <input type="hidden" name="orderId" value="{{$order->id}}">
                            <!--end::Shopping Cart-->
                            <input type="submit" class="btn btn-primary">
                        </div>
                    </div>
                </form>
         
            </div>

            <a href="{{route('users.admin.main.view.page',['user'=>$order->user_id])}}">
    <button  class="btn btn-primary">Back</button></a>
       
        <!--end::Layout-->
    </div>

    
@endsection('content')
