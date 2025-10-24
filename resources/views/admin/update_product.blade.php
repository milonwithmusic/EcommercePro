<!DOCTYPE html>
<html lang="en">

<head>
    {{-- css start --}}

    {{-- Add the CSS . How ?  --}}
    <base href="/public">

    @include('admin.css')
    {{-- css end --}}


    <style type="text/css">
        .div-center {
            text-align: center;
            padding-top: 20px;
        }

        .h2-font {
            font-size: 40px;
            padding-bottom: 20px;

        }

        .text_color {
            color: black;
            padding-bottom: 20px;
        }

        label {
            display: inline-block;
            width: 200px;
        }

        .div_design {
            padding-bottom: 15px;
        }

        .btn-end {
            border: 2px solid white;
            padding: 8px 10px 8px;
        }
    </style>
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

        <!-- product content start -->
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

                <div class="div-center">

                    <h2 class="h2-font text-success" style="text-decoration:dotted">Update Products</h2>

                    <form action="{{ url('/update_product_confirm', $product->id) }}" method="POST"
                        enctype="multipart/form-data">
                        {{-- enctype is required for file uploads --}}
                        @csrf
                        <div class="div_design">
                            <label for="">Product Title</label>
                            <input type="text" name="title" class="text_color" placeholder="Write a title">
                        </div>
                        <div class="div_design">
                            <label for="">Product Description</label>
                            <input type="text" name="description" class="text_color"
                                placeholder="Write a description">
                        </div>
                        <div class="div_design">
                            <label for="">Product Price</label>
                            <input type="number" name="price" class="text_color" placeholder="Input price">
                        </div>
                        <div class="div_design">
                            <label for="">Discount price</label>
                            <input type="number" name="dis_price" class="text_color" placeholder="Discount">
                        </div>
                        <div class="div_design">
                            <label for="">Product Quantity</label>
                            <input type="number" min="0" name="quantity" class="text_color"
                                placeholder="Write Qnty">
                        </div>
                            {{-- Debugging --}}
                            {{-- @dd($category) --}}
                        <div class="div_design">
                            <label for="">Product Category</label>
                            <select name="category" id="" class="text_color">
                                @foreach ($category as $category)
                                    <option value="{{ $category->category_name }}">{{ $category->category_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="div_design">
                            <label for="image">Product Image Here</label>
                            <input type="file" name="image" id="image" accept="image/*"
                                onchange="previewImage(event)">
                            <br><br>
                            <img id="preview" src="#" alt="Image Preview"
                                style="display:none; max-width:200px; margin-top:10px;">
                        </div>
                        <div class="div_design">

                            <input type="submit">
                        </div>
                    </form>
                </div>


            </div>
        </div>
        <!-- product content end -->

        {{-- js files start --}}
        @include('admin.script')
        {{-- js files end --}}

        <script>
            function previewImage(event) {
                const input = event.target;
                const preview = document.getElementById('preview');

                if (input.files && input.files[0]) {
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    };

                    reader.readAsDataURL(input.files[0]);
                }
            }
        </script>

</body>

</html>
