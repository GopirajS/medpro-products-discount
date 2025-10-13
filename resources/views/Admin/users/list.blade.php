@extends('Admin.base')

@section('content')
<div class="container">
    <div class="d-flex flex-column-fluid">
        <div class="container">
            <div class="row">
                @foreach ($users as $user)
                    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                        <div class="card card-custom gutter-b card-stretch">
                            <div class="card-body pt-4">
                                <div class="d-flex justify-content-end">
                                    <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Quick actions" data-placement="left">
                                        <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="ki ki-bold-more-hor"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="d-flex align-items-end mb-7">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 mr-4 mt-lg-0 mt-3"></div>
                                    </div>
                                </div>

                                @php
                                    $orders = App\Models\Order::where('user_id', $user->id)->where('payment_status', 0)->get();
                                    $totalOfAllOrders = 0;

                                    foreach ($orders as $order) {
                                        $totalPrice = $order->total_price;
                                        $totalOfAllOrders += $totalPrice;
                                    }
                                @endphp

                                <div class="mb-7">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-dark-75 font-weight-bolder mr-2">Email:</span>
                                        <a href="#" class="text-muted text-hover-primary">{{$user->email}}</a>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-cente my-1">
                                        <span class="text-dark-75 font-weight-bolder mr-2">Phone:</span>
                                        <a href="#" class="text-muted text-hover-primary">{{$user->phone}}</a>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-dark-75 font-weight-bolder mr-2">Name:</span>
                                        <span class="text-muted font-weight-bold">{{$user->name}}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-dark-75 font-weight-bolder mr-2">Pending Amount:</span>
                                        <span class="text-muted font-weight-bold">{{$totalOfAllOrders}}</span>
                                    </div>
                                </div>
                                <a href="{{route('users.admin.main.view.page',['user'=>$user->id])}}" class="btn btn-block btn-sm btn-light-warning font-weight-bolder text-uppercase py-4">View</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
