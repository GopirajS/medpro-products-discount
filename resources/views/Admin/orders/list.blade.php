@extends('Admin.base')
{{-- {{dd($products)}} --}}
@section('content')
<div class="container">
    <div class="container" style="margin-top: 30px">
       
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
                                    <a href="{{route('orders.admin.order.view',['orderId' => $order->id])}}" class="btn btn-icon btn-light btn-hover-primary btn-sm">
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
                                    
                                   
                                </td>
                            </tr>
                            @endforeach
                            
                           
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
   
</div>
@endsection
