<!DOCTYPE html>
<html lang="en">

<head>
    {{-- css start --}}
    @include('admin.css')
    {{-- css end --}}

    <style>
        .div-center {
            text-align: center;
            padding-top: 20px;
        }

        .h2-font {
            font-size: 40px;
            padding-bottom: 20px;

        }

        .input-color {
            color: teal;
            font-weight: bold;
        }

        .alert .close {
            position: absolute;
            top: 0;
            right: 0;
            padding: 1rem;
        }

        .center {
            margin: auto;
            width: 50%;
            text-align: center;
            margin-top: 30px;
            border: 3px solid rgb(140, 74, 168);
        }

        span {
            display: inline-block;
            border-bottom: 1px solid black;
            padding-bottom: 2px;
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

                    <h2 class="h2-font text-success" style="text-decoration:dotted">Add Category</h2>

                    <form action="{{ url('/add_category') }}" class="form" method="post">
                        @csrf
                        <input type="text" class="input-color" name="category" placeholder="Write category name">
                        <input type="submit" class="btn btn-info"name="submit" value="Add Category">
                    </form>

                </div>

                <table class="center">
                    <tr>
                        <td> <span style="text-decoration: underline">Category Name </span></td>
                        <td><span style="text-decoration: underline">Action</span></td>
                    </tr>
                    @foreach ($data as $data)
                        <tr>
                            <td>{{ $data->category_name }}</td>
                            <td><a onclick="return confirm('Are You Sure?')"
                                    href="{{ url('delete_category', $data->id) }}" class="btn btn-info">Delete</a>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>

        {{-- js files start --}}
        @include('admin.script')
        {{-- js files end --}}
</body>

</html>
