@extends('admin.layout.main')

@section('head')
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection

@section('content')
    @if (session()->has('error'))
        <script>
            Swal.fire({
                heightAuto: false,
                icon: 'error',
                title: 'Error',
                text: '{{ session('error') }}'
            })
        </script>
    @endif

    <div
        class="container d-flex flex-column justify-content-center align-items-center text-center bg-white border rounded-4 ">
        <h1 class="mb-4">LOG IN</h1>
        <form action="{{ route('admin.login.validate') }}" method="POST">
            @csrf
            <input type="text" name="username"
                class="rounded-5 py-2 px-3 my-2 form-control @error('username') is-invalid @enderror" placeholder="Username"
                value="{{ old('username') }}" required>
            @error('username')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
            <input type="password" name="password" class="rounded-5 py-2 px-3 my-2 form-control" id=""
                placeholder="Password" required>
            <button type="submit" class="btn btn-primary rounded-5 text-white py-2 px-3 my-3">Enter</button>
        </form>
    </div>
@endsection

@section('script')
@endsection
