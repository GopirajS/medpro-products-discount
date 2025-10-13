@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">09-09-2023  5.38</h5>
                    {{-- <p class="card-text">With supporting text below as a natural lead-in to additional content.</p> --}}
                    <table class="table">
                        <thead>
                          <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Qty</th>
                            <th scope="col">Price</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>Biriyani</td>
                            <td>1</td>
                            <td>100</td>
                          </tr>
                          <tr>
                            <td>Somasha</td>
                            <td>2</td>
                            <td>30</td>
                          </tr>
                          <tr>
                            <td></td>
                            <td>Total</td>
                            <td>130</td>
                          </tr>
                          
                        </tbody>
                      </table>

                      
                  </div>
            </div>
        </div>
    </div>
</div>
@endsection
