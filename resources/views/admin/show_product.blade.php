<!DOCTYPE html>
<html lang="en">

<head>
    {{-- css start --}}
    @include('admin.css')

    {{-- styling start --}}
    <style type="text/css">
        .center {
            margin: auto;
            width: 50%;
            border: 2px solid white;
            text-align: center;
            margin-top: 40px;
        }

        .font-size {
            font-size: 35px;
            text-align: center;
            padding-top: 20x;
        }
        .th-color {
            background:skyblue;
        }
        .th-design {
            padding: 30px;
        }
    </style>
    {{-- css end --}}
</head>

<body>
    <div class="container-scroller">
        {{-- <div class="row p-0 m-0 proBanner" id="proBanner">
            <div class="col-md-12 p-0 m-0">
                <div class="card-body card-body-padding d-flex align-items-center justify-content-between">
                    <div class="ps-lg-1">
                        <div class="d-flex align-items-center justify-content-between">
                          
                            <a href="https://www.bootstrapdash.com/product/corona-free/?utm_source=organic&utm_medium=banner&utm_campaign=buynow_demo"
                                target="_blank" class="btn me-2 buy-now-btn border-0">Get Pro</a>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <a href="https://www.bootstrapdash.com/product/corona-free/"><i
                                class="mdi mdi-home me-3 text-white"></i></a>
                        <button id="bannerClose" class="btn border-0 p-0">
                            <i class="mdi mdi-close text-white me-0"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div> --}}
        <!-- partial:partials/_sidebar.html -->
        @include('admin.sidebar')
        <!-- partial -->

        <!-- partial:partials/_navbar.html -->
        @include('admin.header')
        <!-- partial -->

        <!-- content start -->
        <div class="main-panel">
            <div class="content-wrapper">

                @if (session()->has('message'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session()->get('message') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
                <h2 class="font-size">All Products</h2>
                <table class="center">
                    <tr class="th-color">
                        <th class="th-design">Product Title</th>
                        <th class="th-design">Description</th>
                        <th class="th-design">Quantity</th>
                        <th class="th-design">Category</th>
                        <th class="th-design">Price</th>
                        <th class="th-design">Discount Price</th>
                        <th class="th-design">Product Image</th>
                        <th class="th-design">Delete</th>
                        <th class="th-design">Edit</th>

                    </tr>
                    @foreach ($product as $prod)
                        <tr>
                            <td>{{ $prod->title }}</td>
                            <td>{{ $prod->description }}</td>
                            <td>{{ $prod->quantity }}</td>
                            <td>{{ $prod->category }}</td>
                            <td>{{ $prod->price }}</td>
                            <td>{{ $prod->discount_price }}</td>
                            <td>

                                @if ($prod->image)
                                    <img src="{{ asset('product/' . $prod->image) }}" alt="Product Image"
                                        width="100">
                                @else
                                    <img src="{{ asset('product/default.jpg') }}" alt="Default Image" width="100">
                                @endif

                                {{-- {{ dd($prod->image) }} --}}
                            </td>
                            <td>
                                <a class="btn btn-danger" onclick="return confirm('Are you sure to DELETE this?')" href="{{ url('delete_product',$prod->id) }}">Delete</a>
                            </td>
                            <td>
                                <a class="btn btn-success" href="{{ url('update_product',$prod->id) }}">Edit</a>
                            </td>

                        </tr>
                    @endforeach

                </table>
            </div>
        </div>
        <!-- content end -->

        {{-- js files start --}}
        @include('admin.script')
        {{-- js files end --}}
</body>

</html>
