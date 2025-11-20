<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Caffeto</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #0b0909; /* negro base del logo */
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .login-container {
            background: #1a1818; /* negro suave */
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 25px rgba(0,0,0,0.5);
            width: 100%;
            max-width: 400px;
            border: 1px solid #3b2f2f;
        }
        .logo {
            width: 150px;
            display: block;
            margin: 0 auto 15px auto;
        }
        h1 {
            text-align: center;
            color: #ffffff;
            margin-bottom: 25px;
            font-weight: 600;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #dcdcdc;
            font-weight: 500;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #2a2727;
            color: white;
            font-size: 14px;
        }
        input:focus {
            outline: none;
            border: 2px solid #c9975b; /* café iluminado */
        }
        .remember-me {
            display: flex;
            align-items: center;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        .remember-me label {
            margin-left: 8px;
            color: #d3d3d3;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #c9975b; /* café principal */
            color: black;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }
        button:hover {
            background: #e0ad72;
            transform: translateY(-2px);
        }
        .error {
            background: #4b1f1f;
            border: 1px solid #a14a4a;
            color: #ffb3b3;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .info-box {
            margin-top: 20px;
            padding: 15px;
            background: #2c2929;
            border-radius: 8px;
            font-size: 13px;
            color: #e9e9e9;
        }
        .info-box strong {
            display: block;
            margin-bottom: 5px;
            color: #c9975b;
        }
    </style>
</head>
<body>
    <div class="login-container">

        <div class="">

        </div>
        <img src="{{ asset('img/Logo-caffeto.png') }}" alt="Logo Caffeto" class="logo">

        <h1><i class=""></i> Caffeto</h1>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="codigo">Usuario</label>
                <input type="text" id="codigo" name="codigo" value="{{ old('codigo') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="remember-me">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Recordarme</label>
            </div>

            <button type="submit">Iniciar Sesión</button>

            </div>
        </form>

        
    </div>
</body>
</html>
