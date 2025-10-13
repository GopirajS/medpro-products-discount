@extends('User.base')
@section('content')
   
    <div class="container">
        <a class="btn btn-primary" style="float: right" href="{{route('address.user.form.page')}}">Add New Address</a>

    </div>
    <div class="container">
        {{-- <div class="d-flex flex-row">
          
            <div class="flex-row-lg-fluid ">
                <div class="row">
                  
                    
                  @foreach ($addresses as $address)
                  <div class="col" style="width: 400px">
                    <div class="card card-custom gutter-b card-stretch">
                        <div class="card-body pt-4 d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-end">
                                <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Quick actions" data-placement="left">
                                    <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="ki ki-bold-more-hor"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                                        <ul class="navi navi-hover">
                                           <a href="{{route('address.user.edite.address.page',['address'=> $address->id])}}"> <li class="navi-header font-weight-bold py-4">
                                            <span class="font-size-lg">Edit</span>
                                        </li></a>
                                            
                                           
                                        </ul>
                                    </div>
                                </div>
                            </div>
                          

                            <div class="mb-7">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-dark-75 font-weight-bolder mr-2">Address</span>
                                    <span  class="text-muted text-hover-primary">{{$address->address1}} <br> {{$address->address2}}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-cente my-2">
                                    <span class="text-dark-75 font-weight-bolder mr-2">Postcode</span>
                                    <span  class="text-muted text-hover-primary">{{$address->postcode}}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-dark-75 font-weight-bolder mr-2">city</span>
                                    <span class="text-muted font-weight-bold">{{$address->city}}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-dark-75 font-weight-bolder mr-2">state</span>
                                    <span class="text-muted font-weight-bold">{{$address->state}}</span>
                                </div>
                            </div>
                           
                        </div>
                    </div>
                </div>
                  @endforeach

                    
                </div>
                
              
            </div>
        </div> --}}
           
            <div class="d-flex flex-column-fluid">
                <div class="container">
                    <div class="row">
                        @foreach ($addresses as $address)
                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6">
                            <div class="card card-custom gutter-b card-stretch">
                                <div class="card-body text-center pt-4">
                                    {{-- <div class="d-flex justify-content-end">
                                        <div class="dropdown dropdown-inline" data-toggle="tooltip" title="" data-placement="left" data-original-title="Quick actions">
                                           
                                            <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                                                <ul class="navi navi-hover">
                                                    <li class="navi-header font-weight-bold py-4">
                                                        <span class="font-size-lg">Choose Label:</span>
                                                        <i class="flaticon2-information icon-md text-muted" data-toggle="tooltip" data-placement="right" title="" data-original-title="Click to learn more..."></i>
                                                    </li>
                                                    <li class="navi-separator mb-3 opacity-70"></li>
                                                    <li class="navi-item">
                                                        <a href="#" class="navi-link">
                                                            <span class="navi-text">
                                                                <span class="label label-xl label-inline label-light-success">Customer</span>
                                                            </span>
                                                        </a>
                                                    </li>
                                                    <li class="navi-item">
                                                        <a href="#" class="navi-link">
                                                            <span class="navi-text">
                                                                <span class="label label-xl label-inline label-light-danger">Partner</span>
                                                            </span>
                                                        </a>
                                                    </li>
                                                    <li class="navi-item">
                                                        <a href="#" class="navi-link">
                                                            <span class="navi-text">
                                                                <span class="label label-xl label-inline label-light-warning">Suplier</span>
                                                            </span>
                                                        </a>
                                                    </li>
                                                    <li class="navi-item">
                                                        <a href="#" class="navi-link">
                                                            <span class="navi-text">
                                                                <span class="label label-xl label-inline label-light-primary">Member</span>
                                                            </span>
                                                        </a>
                                                    </li>
                                                    <li class="navi-item">
                                                        <a href="#" class="navi-link">
                                                            <span class="navi-text">
                                                                <span class="label label-xl label-inline label-light-dark">Staff</span>
                                                            </span>
                                                        </a>
                                                    </li>
                                                    <li class="navi-separator mt-3 opacity-70"></li>
                                                    <li class="navi-footer py-4">
                                                        <a class="btn btn-clean font-weight-bold btn-sm" href="#">
                                                        <i class="ki ki-plus icon-sm"></i>Add new</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                     --}}
                                     <div class="card-body pt-4 d-flex flex-column justify-content-between">
                                        <div class="d-flex justify-content-end">
                                            <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Quick actions" data-placement="left">
                                                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="ki ki-bold-more-hor"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                                                    <ul class="navi navi-hover">
                                                       <a href="{{route('address.user.edite.address.page',['address'=> $address->id])}}"> <li class="navi-header font-weight-bold py-4">
                                                        <span class="font-size-lg">Edit</span>
                                                    </li></a>
                                                        
                                                       
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                      
            
                                        <div class="mb-7">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="text-dark-75 font-weight-bolder mr-2">Address</span>
                                                <span  class="text-muted text-hover-primary">{{$address->address1}} <br> {{$address->address2}}</span>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-cente my-2">
                                                <span class="text-dark-75 font-weight-bolder mr-2">Postcode</span>
                                                <span  class="text-muted text-hover-primary">{{$address->postcode}}</span>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="text-dark-75 font-weight-bolder mr-2">city</span>
                                                <span class="text-muted font-weight-bold">{{$address->city}}</span>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="text-dark-75 font-weight-bolder mr-2">state</span>
                                                <span class="text-muted font-weight-bold">{{$address->state}}</span>
                                            </div>
                                        </div>
                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach

                       
                    </div>
                   
                </div>
            </div>
    </div>
@endsection('content')
