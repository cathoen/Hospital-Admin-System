@extends('perawat.layout.main')

@section('head')
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Verdana', sans-serif;
        }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: url('https://www.perawat.co.id/wp-content/uploads/2022/12/Situs-Perawat-Dan-Indonesia-1024x561.webp') no-repeat;
            background-size: cover;
            background-position: center;
        }
        .wrapper {
            position: relative;
            width: 400px;
            height: 440px;
            background: aliceblue;
            border: 2px solid rgba(255, 255, 255, .5);
            border-radius: 20px;
            backdrop-filter: blur(20px);
            box-shadow: 0 0 30px rgba(0, 0, 0, .5);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .wrapper .form-box {
            width: 100%;
            padding: 40px;
        }
        .form-box h2 {
            font-size: 2em;
            color: #162938;
            text-align: center;
            font-weight: 600;
        }
        .input-box {
            position: relative;
            width: 100%;
            height: 50px;
            border-bottom: 2px solid #162938;
            margin: 30px 0;
        }
        .input-box label {
            position: absolute;
            top: 50%;
            left: 35px;
            transform: translateY(-50%);
            font-size: 1em;
            color: #162938;
            font-weight: 500;
            pointer-events: none;
            transition: .5s;
        }
        .input-box input:focus~label,
        .input-box input:valid~label {
            top: -5px;
            left: 5px;
        }
        .input-box input {
            width: 100%;
            height: 100%;
            background: transparent;
            border: none;
            outline: none;
            font-size: 1em;
            color: #162938;
            font-weight: 600;
            padding: 0 5px 0 35px;
        }
        .input-box .icon {
            position: absolute;
            left: 5px;
            font-size: 1.2em;
            color: #162938;
            line-height: 50px;
        }
        .btn {
            width: 100%;
            height: 45px;
            background: #162938;
            border: none;
            outline: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1em;
            color: white;
            font-weight: 500;
        }
        @media (max-width: 768px) {
            .wrapper {
                width: 95%;
                max-width: 360px;
            }

            .wrapper .form-box {
                padding: 15px;
            }

            .form-box h2 {
                font-size: 1.5em;
            }

            .input-box {
                margin: 20px 0;
            }
        }

        @media (max-width: 480px) {
            .wrapper {
                width: 95%;
                max-width: 320px;
            }

            .wrapper .form-box {
                padding: 10px;
            }

            .form-box h2 {
                font-size: 1.2em;
            }

            .input-box {
                margin: 15px 0;
            }
        }
    </style>
@endsection

@section('content')

    @if (session()->has('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '{{ session("error") }}'
            })
        </script>
    @endif

    <div class="container d-flex justify-content-center wrapper">
    <!-- <div class="wrapper"> -->

        <div class="form-box login"> 
            <h2>Login</h2>
            <form action="/login" method="POST">
                @csrf
                <div class="input-box">
                    <span class="icon"><ion-icon name="person-outline"></ion-icon></span>
                    <input type="text" name="username" class="@error('username') is-invalid @enderror" value="{{ old('username') }}" required>
                    @error('username')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                    <label>Username</label>
                </div>
                <div class="input-box">
                    <span class="icon"><ion-icon name="lock-closed-outline"></ion-icon></span>
                    <input type="password" name="password" required>
                    <label>Password</label>
                </div>
                <button type="submit" class="btn btn-primary" >Login</button>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
@endsection
