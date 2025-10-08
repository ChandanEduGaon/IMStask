<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Inventory Management System</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body>
    <div class="flex items-center justify-between p-4 bg-gray-500">
        <div class="flex items-center gap-2">
            <a href="{{ route('home') }}" class="mr-4">
                <h1 class="text-white">IMS</h1>
            </a>
            @if (\Auth::user())
                <a href="{{ route('product.cat') }}" class="text-sm font-bold">Product Category</a>
                <a href="{{ route('product.list') }}" class="text-sm font-bold">Product List</a>
            @endif
        </div>
        <div class="flex items-center gap-2">
            @if (\Auth::user())
                <a href="{{ route('logout') }}"> <button
                        class="border cursor-pointer hover:bg-white hover:text-black border-red-500 text-white py-2 px-4 rounded-full text-sm">Logout</button></a>
            @else
                <a href="{{ route('login') }}"> <button
                        class="border cursor-pointer hover:bg-white hover:text-black border-blue-500 text-white py-2 px-4 rounded-full text-sm">Login</button></a>
                <a href="{{ route('register') }}"> <button
                        class="bg-blue-500 cursor-pointer hover:bg-white hover:text-black text-white py-2 px-4 rounded-full text-sm">Register</button></a>
            @endif
        </div>
    </div>

    @yield('content')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    @stack('script')
</body>

</html>
