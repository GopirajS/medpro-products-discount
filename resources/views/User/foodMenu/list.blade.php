@extends('User.base')
@section('content')

    <style>
        .center-text {
            text-align: center;
        }
    </style>


    <div class="container">
        <!--begin::Page Layout-->
        <div class="d-flex flex-row">
            <!--begin::Layout-->
            <div class="flex-row-fluid">

                <form id="orderForm">

                    <!--begin::Advance Table Widget 10-->
                    <div class="card card-custom">
                        <!--begin::Header-->

                        <div class="card-header border-0 py-5">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label font-weight-bolder text-dark">Food Menu</span>
                            </h3>
                        </div>

                        <div class="card-body py-0">
                            <!--begin::Table-->
                            <div class="table-responsive">
                                <table class="table table-head-custom table-vertical-center" id="kt_advance_table_widget_4">
                                    <thead>
                                        <tr class="text-left">
                                            <th class="pl-0" style="min-width: 120px"></th>
                                            <th style="min-width: 110px">Item</th>
                                            <th style="min-width: 120px">Sale Price</th>
                                            <th style="min-width: 120px">Action</th>
                                            <th style="min-width: 120px">Sub total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($categories))
                                            @foreach ($categories as $category)
                                                @if (!$category->getAllProducts->isEmpty())
                                                    <tr style="border: none;">
                                                        <th colspan="5"
                                                            style="text-align: center; font-family: 'Arial', sans-serif; font-size: 16px; ">
                                                            {{ $category->title }}</th>
                                                    </tr>
                                                    @foreach ($category->getAllProducts as $product)
                                                        @php

                                                            $user_menu = $product
                                                                ->userMenuForUser()
                                                                ->where('user_id', Auth::user()->id)
                                                                ->first();
                                                        @endphp


                                                        @csrf
                                    <tbody>

                                        <tr style="border: none">
                                            <td class="">
                                                <span class="symbol symbol-75 mr-3 mt-1">
                                                    <span class="symbol-label"
                                                        style="background-image: url('{{ asset('images/' . $product->image) }}')"></span>
                                                </span>
                                            </td>
                                            <td>
                                                <span
                                                    class="text-dark-75 font-weight-bolder d-block font-size-lg">{{ $product->title }}</span>
                                            </td>
                                            <td>
                                                <span id="sale_price_{{ $product->id }}"
                                                    class="text-dark-75 font-weight-bolder d-block font-size-lg">$
                                                    {{ $product->max_sale_price }}</span>
                                            </td>

                                            <td class="pr-0 text-right">
                                                <div class="d-flex flex-column mr-2">
                                                    <div class="d-flex align-items-center mt-2">
                                                        <a href="javascript:void(0);"
                                                            class="btn btn-xs btn-light-success btn-icon mr-2"
                                                            onclick="updateValue('minus', {{ $product->id }})">
                                                            <i class="ki ki-minus icon-xs"></i>
                                                        </a>
                                                        <span id="valueSpan_{{ $product->id }}"
                                                            class="font-weight-bold mr-2 text-dark-75 font-size-lg"
                                                            data-min="0" data-max="100">0</span>
                                                        <a href="javascript:void(0);"
                                                            class="btn btn-xs btn-light-success btn-icon"
                                                            onclick="updateValue('plus', {{ $product->id }})">
                                                            <i class="ki ki-plus icon-xs"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                            <!-- Add hidden input for product ID -->
                                            <input type="hidden" name="product_ids[]" value="{{ $product->id }}">
                                            <!-- Add hidden input for product quantity -->
                                            <input type="hidden" name="product_quantities[]"
                                                id="product_quantity_{{ $product->id }}" value="0">
                                            <td>
                                                <span id="sub_total_{{ $product->id }}">$0.00</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                        @endif
                                        @endforeach
                                        @endif
                                        <tr class="text-left">
                                            <th class="pl-0" style="min-width: 120px"></th>
                                            <th style="min-width: 110px"></th>
                                            <th style="min-width: 120px"> </th>
                                            <th style="min-width: 120px">Total Price</th>
                                            <th style="min-width: 120px"><span id="total_price">$0.00</span></th>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>

                            <div class="m-3" style="float: right;">
                                <button type="button" class="btn btn-primary" id="placeOrderButton"
                                    style="display: none">Place Order</button>
                            </div>
                            <!--end::Table-->
                        </div>

                        <!--end::Body-->
                    </div>
                </form>
                <!--end::Advance Table Widget 10-->
            </div>
        </div>
    </div>



    <script>
        let totalPrice = 0; // Initialize total price

        function updateSubTotal(productId, quantity) {
            const salePrice = parseFloat(document.getElementById(`sale_price_${productId}`).innerText.replace('$', ''));
            const subTotal = salePrice * quantity;
            const subTotalElement = document.getElementById(`sub_total_${productId}`);
            subTotalElement.innerText = `$${subTotal.toFixed(2)}`;

            // Update the total price
            updateTotalPrice();

            const placeOrderButton = document.getElementById('placeOrderButton');
            if (totalPrice > 1) {
                placeOrderButton.style.display = 'block'; // Show the button
            } else {
                placeOrderButton.style.display = 'none'; // Hide the button
            }
        }

        function updateTotalPrice() {
            totalPrice = 0; // Reset total price

            // Loop through all product subtotals and calculate the total price
            const subTotalElements = document.querySelectorAll('[id^="sub_total_"]');
            subTotalElements.forEach(element => {
                const subTotalValue = parseFloat(element.innerText.replace('$', ''));
                totalPrice += subTotalValue;
            });

            // Update the total price element
            const totalPriceElement = document.getElementById('total_price');
            totalPriceElement.innerText = `$${totalPrice.toFixed(2)}`;
        }
    </script>



    <script>
        let productQuantities = {}; // Object to store product quantities

        function updateValue(operation, productId) {
            const span = document.getElementById(`valueSpan_${productId}`);
            let currentValue = parseInt(span.innerText);
            const minValue = parseInt(span.getAttribute('data-min'));
            const maxValue = parseInt(span.getAttribute('data-max'));

            if (operation === 'plus') {
                if (currentValue < maxValue) {
                    currentValue++;
                }
            } else if (operation === 'minus') {
                if (currentValue > minValue) {
                    currentValue--;
                }
            }

            span.innerText = currentValue;

            // Update the hidden input for product quantity
            productQuantities[productId] = currentValue;

            // Call the function to update subtotal and total price
            updateSubTotal(productId, currentValue);
        }

        // Function to submit the form with updated product quantities
        function submitForm() {
            const form = document.getElementById('orderForm');

            // Add a hidden input for product quantities
            const quantitiesInput = document.createElement('input');
            quantitiesInput.type = 'hidden';
            quantitiesInput.name = 'product_quantities';
            quantitiesInput.value = JSON.stringify(productQuantities);

            form.appendChild(quantitiesInput);
            // Submit the form
            // form.submit();

        }
    </script>

    <script>
        $('#placeOrderButton').click(function() {
           
            $.ajax({
                url: '{{ route('order.process') }}',
                type: 'POST',
                data: {
                    product_quantities: JSON.stringify(productQuantities) 
                },

                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') 
                },
                success: function(response) {
                    // Redirect to the returned URL
                    if(response.url) {
                        window.location.href = response.url;
                    }
                },
                error: function() {
                    $('#response').text('An error occurred').css('color', 'red');
                }
            });
        });
    </script>

@endsection('content')
