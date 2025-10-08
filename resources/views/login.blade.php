<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login - Page</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body>
    <div class="p-3 w-full">
        <div class="flex justify-center">
            <h1 class="text-2xl">Login Page</h1>
        </div>

        <div class="max-w-[500px] m-auto mt-20">
            <form action="{{route('login.check')}}" method="POST" class="flex flex-col gap-3">

                @csrf
                <div class="flex flex-col">
                    <label for="email">Email</label>
                    <input type="email" class="border border-gray-300 rounded-full py-2 px-4" id="email"
                        name="email" placeholder="Enter email..">
                </div>
                <div class="flex flex-col">
                    <label for="password">Password</label>
                    <input type="password" class="border border-gray-300 rounded-full py-2 px-4" id="password"
                        name="password" placeholder="Enter password..">
                </div>
                <div class="flex flex-col">
                    <button
                        class="w-full bg-blue-500 text-sm py-2 px-4 hover:bg-blue-600 text-white rounded-full">Login</button>
                </div>
            </form>
            <div class="flex items-center justify-center text-red-500">
            @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        </div>
            <span>Do not have an account? <a class="text-blue-500" href="{{route('register')}}">register</a></span>
        </div>

    </div>
</body>

</html>
