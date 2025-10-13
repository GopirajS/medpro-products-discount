@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Order Menu') }}</div>

                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>

                                    <th scope="col">Image</th>

                                    <th scope="col">Name</th>
                                    <th scope="col">Price</th>
                                    <th scope="col"></th>
                                    <th scope="col">Qty</th>
                                    <th scope="col"></th>
                                    <th scope="col">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>

                                    <td></td>
                                    <td>Biriyani</td>
                                    <td>100 </td>
                                    <td>X </td>
                                    <td style="width: 60px">
                                            <input type="number" class="form-control" aria-label="Sizing example input"
                                                aria-describedby="inputGroup-sizing-sm">
                                            
                                    </td>
                                    <td>= </td>

                                    <td> 100</td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
