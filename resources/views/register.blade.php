<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register - Page</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body>
    <div class="p-3 w-full">
        <div class="flex justify-center">
            <h1 class="text-2xl">Register Page</h1>
        </div>
        

        <div class="max-w-[500px] m-auto mt-20">
            <form action="{{ route('register.save') }}" method="POST" class="flex flex-col gap-3">
                @csrf
                <div class="flex flex-col">
                    <label for="name" class="text-sm">Name</label>
                    <input type="text" class="border border-gray-300 rounded-full py-2 px-4" id="name"
                        name="name" placeholder="Enter name..">
                </div>
                <div class="flex flex-col">
                    <label for="email" class="text-sm">Email</label>
                    <input type="email" class="border border-gray-300 rounded-full py-2 px-4" id="email"
                        name="email" placeholder="Enter email..">
                </div>
                <div class="flex flex-col">
                    <label for="password" class="text-sm">Password</label>
                    <input type="password" class="border border-gray-300 rounded-full py-2 px-4" id="password"
                        name="password" placeholder="Enter password..">
                </div>
                <div class="flex flex-col">
                    <label for="cnf_pass" class="text-sm">Confirm Password</label>
                    <input type="password" class="border border-gray-300 rounded-full py-2 px-4" id="cnf_pass"
                        name="password_confirmation" placeholder="Confirm Pass..">
                </div>
                <div class="flex flex-col">
                    <button
                        class="w-full bg-blue-500 text-sm py-2 px-4 hover:bg-blue-600 text-white rounded-full">Submit</button>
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
            <span>Already have an account? <a class="text-blue-500" href="{{ route('login') }}">login</a></span>
        </div>

    </div>
</body>

</html>
