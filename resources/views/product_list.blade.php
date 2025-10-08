@extends('layout')

@section('content')
    <div class="flex p-4 flex-col">
        <h1 class="text-xl ">Product List</h1>

        <div class="flex flex-col">
            <div class="flex items-center justify-between bg-gray-300 p-3">
                <div class="flex gap-4 items-center">
                    <div class="flex">
                        <input type="text" id="serach_name" placeholder="Search by name..."
                            class="border border-gray-500 rounded-full py-2 px-4">
                    </div>

                    <div class="flex flex-col">
                        <label for="myRange">Min Price</label>
                        <input type="range" id="myRange" min="100" max="1000" value="200">
                        <output for="myRange" id="rangeValue">200</output>
                    </div>
                </div>
                <div class="flex">
                    <button id="add_new"
                        class="bg-green-500 text-white text-sm py-2 px-4 cursor-pointer hover:bg-green-600">Add
                        New</button>
                </div>
            </div>
            <div class="flex flex-col">
                <div class="grid grid-cols-8 font-bold py-2 px-3">
                    <div>#</div>
                    <div>Name</div>
                    <div>Image</div>
                    <div>Stock</div>
                    <div>Price</div>
                    <div>Category</div>
                    <div>Date</div>
                    <div class="flex justify-end">Action</div>
                </div>
                <div class="flex flex-col" id="datatable">

                </div>
                <div class="flex items-center justify-end gap-2 mt-4">
                    <span id="pageination"></span>
                    <div class="flex items-center gap-2">
                        <button
                            class="bg-blue-500 py-2 px-4 text-xs text-white cursor-pointer hover:bg-blue-600 disabled:opacity-50"
                            id="prev">Prev</button>
                        <button
                            class="bg-blue-500 py-2 px-4 text-xs text-white cursor-pointer hover:bg-blue-600 disabled:opacity-50"
                            id="next">Next</button>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <div id="model">
        <div class="hidden justify-center items-center backdrop-blur-sm bg-white/30 w-full h-full top-0 fixed"
            id="create_model">
            <div class="flex w-[50%] flex-col bg-white rounded-sm p-4">
                <div class="flex  justify-between items-center ">
                    <h1>Add Product Details</h1>
                    <button id="create_model_close" class="cursor-pointer">Close</button>
                </div>
                <form id="productFrom" enctype="multipart/form-data" class="flex flex-col">
                    @csrf
                    <div class="flex flex-col mt-4">
                        <label for="name" class="text-sm">Name</label>
                        <input type="text" class="border border-gray-300 rounded-full py-2 px-4" id="name"
                            name="name" placeholder="Enter name...">
                    </div>
                    <div class="flex flex-col mt-4">
                        <label for="category" class="text-sm">Select Category</label>
                        <select name="category" id="cat_id" class="border border-gray-300 rounded-full py-2 px-4">
                            @if ($categories)
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->cat_name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="flex flex-col mt-4">
                        <label for="image" class="text-sm">Product Image</label>
                        <input type="file" class="border border-gray-300 rounded-full py-2 px-4" id="image"
                            name="image">
                    </div>
                    <div class="flex flex-col mt-4">
                        <label for="stock" class="text-sm">Product Stock</label>
                        <input type="number" class="border border-gray-300 rounded-full py-2 px-4" id="stock"
                            name="stock" placeholder="Enter stock...">
                    </div>
                    <div class="flex flex-col mt-4">
                        <label for="price" class="text-sm">Product Price</label>
                        <input type="number" class="border border-gray-300 rounded-full py-2 px-4" id="price"
                            name="price" placeholder="Enter price...">
                    </div>
                    <div class="flex flex-col mt-4">
                        <button id="save_product" type="submit"
                            class="w-full bg-blue-500 text-sm py-2 px-4 hover:bg-blue-600 text-white rounded-full cursor-pointer">Save</button>
                    </div>
                </form>
                <div id="errors" class="text-red-500">

                </div>
            </div>

        </div>
    </div>




    @push('script')
        <script>
            let page = 0
            let listcount = 0;
            const fetchList = (name = "", price = "") => {

                $.ajax({
                    type: "GET",
                    url: "{{ route('product.list.data') }}",
                    data: {
                        page: page,
                        name: name,
                        price: price
                    },
                    dataType: "json",
                    success: function(response) {

                        let html = ``;

                        if (response.status) {
                            $('#datatable').html('')
                            $('#pageination').html('')
                            listcount = response.data.length

                            response.data.forEach((e, i) => {
                                html += `<div class="grid grid-cols-8 py-2 px-3 items-center ${i % 2 === 0 ? 'bg-gray-300' : ''}">
                        <div>${e.id}</div>
                        <div>${e.product_name}</div>
                        <div><img src="{{ asset('/storage') }}/${e.product_image}" class="w-40 h-40"/></div>
                        <div>${e.product_stock}</div>
                        <div>${e.product_price}</div>
                        <div>${e.cat_name}</div>
                        <div>${e.created_at}</div>
                        <div class="flex justify-end">
                            <div class="flex items-center gap-2">
                                <button class="text-blue-500 cursor-pointer text-sm" onclick="getData(${e.id})">Edit</button>
                                <button class="text-red-500 cursor-pointer text-sm" onclick="deleteData(${e.id})">Delete</button>
                            </div>
                        </div>
                    </div>`
                            });

                            $('#datatable').append(html)
                            $('#pageination').append(`Showing ${page * 5 + 1} to ${(page + 1) * 5}`)

                            if (response.data.length < 5) {
                                $('#next').attr('disabled', true);
                            } else {
                                $('#next').removeAttr('disabled');
                            }
                            if (page === 0) {
                                $('#prev').attr('disabled', true);
                            } else {
                                $('#prev').removeAttr('disabled');
                            }

                        }
                    }
                });
            }

            const deleteData = (id) => {
                $.ajax({
                    type: "GET",
                    url: "{{ route('product.delete') }}",
                    data: {
                        id: id
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status) {
                            alert("Deleted successfully")
                            fetchList()
                        }

                    }
                });
            }

            const getData = (id) => {
                $.ajax({
                    type: "GET",
                    url: "{{ route('product.get.data') }}",
                    data: {
                        id: id
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status) {
                            console.log(response.data);


                            $('#model').append(`<div class="flex justify-center items-center backdrop-blur-sm bg-white/30 w-full h-full top-0 fixed"
                                id="update_model">
                                <div class="flex w-[50%] flex-col bg-white rounded-sm p-4">
                                    <div class="flex  justify-between items-center ">
                                        <h1>Update Product Details</h1>
                                        <button onclick="closeModel('update_model')" class="cursor-pointer">Close</button>
                                    </div>
                                    <form id="productUpdateFrom" action="{{ route('product.update') }}" method="POST" enctype="multipart/form-data" class="flex flex-col">
                                        @csrf
                                        <div class="flex flex-col mt-4">
                                             <input type="hidden" name="id" value="${response.data.id}" />
                                            <label for="name" class="text-sm">Name</label>
                                            <input type="text" value="${response.data.product_name}" class="border border-gray-300 rounded-full py-2 px-4" id="name"
                                                name="name" placeholder="Enter name...">
                                        </div>
                                        <div class="flex flex-col mt-4">
                                            <label for="category" class="text-sm">Select Category</label>
                                            <select name="category" id="cat_id" class="border border-gray-300 rounded-full py-2 px-4">
                                                @if ($categories)
                                                    @foreach ($categories as $category)
                                                        <option ${response.data.category_id === {{ $category->id }} ? 'selected' : ''} value="{{ $category->id }}">{{ $category->cat_name }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                        <div class="flex flex-col mt-4">
                                            <img src="{{ asset('/storage') }}/${response.data.product_image}"  class="w-40 h-40"/>
                                        </div>
                                        <div class="flex flex-col mt-4">
                                            <label for="image" class="text-sm">Product Image</label>
                                            <input type="file" class="border border-gray-300 rounded-full py-2 px-4" id="image"
                                                name="image">
                                        </div>
                                        <div class="flex flex-col mt-4">
                                            <label for="stock" class="text-sm">Product Stock</label>
                                            <input type="number" value="${response.data.product_stock}" class="border border-gray-300 rounded-full py-2 px-4" id="stock"
                                                name="stock" placeholder="Enter stock...">
                                        </div>
                                        <div class="flex flex-col mt-4">
                                            <label for="price" class="text-sm">Product Price</label>
                                            <input type="number" value="${response.data.product_price}" class="border border-gray-300 rounded-full py-2 px-4" id="price"
                                                name="price" placeholder="Enter price...">
                                        </div>
                                        <div class="flex flex-col mt-4">
                                            <button id="update_product" type="submit"
                                                class="w-full bg-blue-500 text-sm py-2 px-4 hover:bg-blue-600 text-white rounded-full cursor-pointer">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>`);
                        }

                    }
                });
            }

            const closeModel = (id) => {
                $('#' + id).remove()
            }





            $(document).ready(function() {
                $('#add_new').click(function(e) {
                    e.preventDefault();
                    $("#model").find("#create_model").removeClass('hidden');;
                    $("#model").find("#create_model").addClass('flex');;
                });
                $('#create_model_close').click(function(e) {
                    e.preventDefault();
                    $("#model").find("#create_model").removeClass('flex');;
                    $("#model").find("#create_model").addClass('hidden');;
                });



                fetchList()

                $('#productFrom').submit(function(e) {
                    e.preventDefault();
                    let formData = new FormData(this); // Pass the form element directly

                    console.log(formData);


                    $.ajax({
                        url: "{{ route('product.create') }}", // Replace with your route name
                        type: 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            // Handle successful upload (e.g., display success message, update UI)
                            console.log(response);

                            if (response.status) {
                                $("#model").find("#create_model").removeClass('flex');;
                                $("#model").find("#create_model").addClass('hidden');;
                                fetchList()
                            }
                        },
                        error: function(error) {
                            // Handle errors (e.g., display error messages)
                            console.log(error.responseJSON.message);
                            // error.responseJSON.errors.forEach(element => {
                            $("#errors").append(`${error.responseJSON.message}`)
                            // });
                        }
                    });
                });

                $('#model').on('submit', '#productUpdateFrom', function() {
                    console.log("hello");

                });

                $('#productUpdateFrom').submit(function(e) {
                    e.preventDefault();
                    let formData = new FormData(this); // Pass the form element directly

                    console.log(formData);


                    $.ajax({
                        url: "{{ route('product.update') }}", // Replace with your route name
                        type: 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            // Handle successful upload (e.g., display success message, update UI)
                            console.log(response);

                            if (response.status) {
                                $("#model").find("#create_model").removeClass('flex');;
                                $("#model").find("#create_model").addClass('hidden');;
                                fetchList()
                            }
                        },
                        error: function(error) {
                            // Handle errors (e.g., display error messages)
                            console.log(error);
                        }
                    });
                });

                $('#next').click(function(e) {
                    e.preventDefault();
                    page = page + 1
                    fetchList();

                });
                $('#prev').click(function(e) {
                    e.preventDefault();
                    page = page - 1
                    fetchList();
                });


                $('#serach_name').keyup(function(e) {
                    let name = $(this).val();
                    fetchList(name, "")


                });

                const rangeInput = document.getElementById('myRange');
                const outputElement = document.getElementById('rangeValue');

                outputElement.textContent = rangeInput.value;

                rangeInput.addEventListener('input', function() {
                    outputElement.textContent = this.value;
                    fetchList("", this.value)
                });

            });
        </script>
    @endpush
@endsection
