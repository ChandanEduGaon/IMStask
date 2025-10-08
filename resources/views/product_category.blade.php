@extends('layout')

@section('content')
    <div class="flex p-4 flex-col">
        <h1 class="text-xl ">Product Cats</h1>

        <div class="flex flex-col">
            <div class="flex items-center justify-between bg-gray-300 p-3">
                <div class="flex"></div>
                <div class="flex">
                    <button id="add_new"
                        class="bg-green-500 text-white text-sm py-2 px-4 cursor-pointer hover:bg-green-600">Add
                        New</button>
                </div>
            </div>
            <div class="flex flex-col">
                <div class="grid grid-cols-4 font-bold py-2 px-3">
                    <div>#</div>
                    <div>Name</div>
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
                    <h1>Add Category Details</h1>
                    <button id="create_model_close" class="cursor-pointer">Close</button>
                </div>
                <div class="flex flex-col mt-4">
                    <label for="name" class="text-sm">Name</label>
                    <input type="text" class="border border-gray-300 rounded-full py-2 px-4" id="cat_name"
                        name="name" placeholder="Enter name..">
                </div>
                <div class="flex flex-col mt-4">
                    <button id="save_cat_name"
                        class="w-full bg-blue-500 text-sm py-2 px-4 hover:bg-blue-600 text-white rounded-full cursor-pointer">Save</button>
                </div>
            </div>
        </div>
    </div>




    @push('script')
        <script>
            let page = 0
            let listcount = 0;
            const fetchList = () => {

                $.ajax({
                    type: "GET",
                    url: "{{ route('product.cat.list') }}",
                    data: {
                        page: page
                    },
                    dataType: "json",
                    success: function(response) {
                        let html = ``;

                        if (response.status) {
                            $('#datatable').html('')
                            $('#pageination').html('')
                            listcount = response.data.length

                            response.data.forEach((e, i) => {
                                html += `<div class="grid grid-cols-4 py-2 px-3 ${i % 2 === 0 ? 'bg-gray-300' : ''}">
                        <div>${e.id}</div>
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
                    url: "{{ route('product.cat.delete') }}",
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
            const updateCat = (id) => {


                const name = $('#up_cat_name').val()

                $.ajax({
                    type: "POST",
                    url: "{{ route('product.cat.update') }}",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        id: id,
                        name: name
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status) {
                            alert("Updated successfully")
                            closeModel('update_model')
                            fetchList()
                        }

                    }
                });
            }

            const getData = (id) => {
                $.ajax({
                    type: "GET",
                    url: "{{ route('product.cat.get') }}",
                    data: {
                        id: id
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status) {

                            $('#model').append(`<div class="flex justify-center items-center backdrop-blur-sm bg-white/30 w-full h-full top-0 fixed"
                                id="update_model">
                                <div class="flex w-[50%] flex-col bg-white rounded-sm p-4">
                                    <div class="flex  justify-between items-center ">
                                        <h1>Update Category Details</h1>
                                        <button onclick="closeModel('update_model')" class="cursor-pointer">Close</button>
                                    </div>
                                    <div class="flex flex-col mt-4">
                                        <label for="name" class="text-sm">Name</label>
                                        <input type="text" value="${response.data.cat_name}" class="border border-gray-300 rounded-full py-2 px-4" id="up_cat_name"
                                            name="name" placeholder="Enter name..">
                                    </div>
                                    <div class="flex flex-col mt-4">
                                        <button id="update_cat_name"
                                            class="w-full bg-blue-500 text-sm py-2 px-4 hover:bg-blue-600 text-white rounded-full cursor-pointer" onclick="updateCat(${response.data.id})">Save</button>
                                    </div>
                                </div>
                            </div>`);
                        }

                    }
                });
            }

            const closeModel = (id) =>{
                $('#'+id).remove()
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

                $('#save_cat_name').click(function(e) {
                    e.preventDefault();
                    const name = $('#cat_name').val()
                    if (name !== "") {
                        $.ajax({
                            type: "POST",
                            url: "{{ route('product.cat.create') }}",
                            data: {
                                "_token": "{{ csrf_token() }}",
                                name: name
                            },
                            dataType: "json",
                            success: function(response) {
                                if (response.status) {

                                    $("#model").find("#create_model").removeClass(
                                        'flex');;
                                    $("#model").find("#create_model").addClass(
                                        'hidden');;
                                    fetchList()
                                } else {
                                    alert(response.msg)
                                }

                            }
                        });

                    } else {
                        console.log("Feild empty");

                    }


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

            });
        </script>
    @endpush
@endsection
