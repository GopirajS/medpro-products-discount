@extends('User.base')
@section('content')
   
<div class="container">
   <div class="d-flex flex-column-fluid">
    <div class="container">
        <div class="card card-custom">
            <div class="card-body p-0">
                <div class="wizard wizard-3" id="kt_wizard_v3" data-wizard-state="step-first" data-wizard-clickable="true">
                   
                    <div class="row justify-content-center py-10 px-8 py-lg-12 px-lg-10">
                        <div class="col-xl-12 col-xxl-7">
                            <form class="form" action="{{route('address.user.save.new')}}" method="POST">
                                @csrf
                                <div class="pb-5" data-wizard-type="step-content" data-wizard-state="current">

                                    @if (isset($address))
                                    <h4 class="mb-10 font-weight-bold text-dark">Edite address</h4>

                                    @else
                                    <h4 class="mb-10 font-weight-bold text-dark">Add New address</h4>
                                        
                                    @endif
                                    <div class="form-group">
                                        <label>Address Line 1</label>
                                        <input type="text" class="form-control" name="address1" placeholder="Address Line 1" value="{{isset($address->address1) ? $address->address1 : ""}}" />

                                         @if ($errors->has('address1'))
                                          <span class="text-danger">{{ $errors->first('address1') }}</span>
                                          @endif                                    </div>
                                    <div class="form-group">
                                        <label>Address Line 2</label>
                                        <input type="text" class="form-control" name="address2" placeholder="Address Line 2" value="{{isset($address->address2) ? $address->address2 : ""}}" />

                                         @if ($errors->has('address2'))
                                          <span class="text-danger">{{ $errors->first('address2') }}</span>
                                          @endif                                    </div>
                                    <div class="row">
                                        <div class="col-xl-6">
                                            <div class="form-group">
                                                <label>Postcode</label>
                                                <input type="text" class="form-control" name="postcode" placeholder="Postcode" value="{{isset($address->postcode) ? $address->postcode : ""}}" />

                                         @if ($errors->has('postcode'))
                                          <span class="text-danger">{{ $errors->first('postcode') }}</span>
                                          @endif                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="form-group">
                                                <label>City</label>
                                                <input type="text" class="form-control" name="city" placeholder="City" value="{{isset($address->city) ? $address->city : ""}}" />

                                         @if ($errors->has('city'))
                                          <span class="text-danger">{{ $errors->first('city') }}</span>
                                          @endif                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-6">
                                            <div class="form-group">
                                                <label>State</label>
                                                <input type="text" class="form-control" name="state" placeholder="State" value="{{isset($address->state) ? $address->state : ""}}" />

                                         @if ($errors->has('state'))
                                          <span class="text-danger">{{ $errors->first('state') }}</span>
                                          @endif                                            </div>
                                        </div>
                                       
                                    </div>
                                </div>
                               
                                <div class="d-flex justify-content-between border-top mt-5 pt-10">
                                    <div class="mr-2">
                                        <a href="{{route('address.user.list.page')}}">
                                        <button type="button"  class="btn btn-light-primary font-weight-bolder text-uppercase px-9 py-4" >Back</button>
                                    </a>
                                    </div>
                                    <div>
                                        <button type="submit" class="btn btn-success font-weight-bolder text-uppercase px-9 py-4" >Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
