<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Estudiantes | App login</title>

    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            overflow:hidden;
            font-family:'Poppins',sans-serif;
            background:#050816;
            position:relative;
        }

        /* Fondo animado */
        body::before{
            content:'';
            position:absolute;
            width:900px;
            height:900px;
            background:radial-gradient(circle,#00f7ff33 0%, transparent 70%);
            top:-300px;
            left:-300px;
            animation:move1 10s infinite alternate;
        }

        body::after{
            content:'';
            position:absolute;
            width:800px;
            height:800px;
            background:radial-gradient(circle,#ff00ea33 0%, transparent 70%);
            bottom:-250px;
            right:-250px;
            animation:move2 12s infinite alternate;
        }

        @keyframes move1{
            from{
                transform:translate(0,0);
            }
            to{
                transform:translate(100px,80px);
            }
        }

        @keyframes move2{
            from{
                transform:translate(0,0);
            }
            to{
                transform:translate(-120px,-100px);
            }
        }

        /* Partículas */
        .particles span{
            position:absolute;
            display:block;
            width:4px;
            height:4px;
            background:white;
            border-radius:50%;
            opacity:.6;
            animation:float 15s linear infinite;
        }

        .particles span:nth-child(1){
            left:10%;
            animation-duration:10s;
            top:100%;
        }

        .particles span:nth-child(2){
            left:30%;
            animation-duration:14s;
            top:100%;
        }

        .particles span:nth-child(3){
            left:50%;
            animation-duration:11s;
            top:100%;
        }

        .particles span:nth-child(4){
            left:70%;
            animation-duration:18s;
            top:100%;
        }

        .particles span:nth-child(5){
            left:90%;
            animation-duration:13s;
            top:100%;
        }

        @keyframes float{
            from{
                transform:translateY(0) scale(1);
                opacity:0;
            }
            to{
                transform:translateY(-120vh) scale(2);
                opacity:1;
            }
        }

        .container{
            position:relative;
            width:450px;
            padding:40px;
            border-radius:30px;
            backdrop-filter:blur(25px);
            background:rgba(255,255,255,0.07);
            border:1px solid rgba(255,255,255,0.1);
            box-shadow:
                0 0 40px rgba(0,255,255,.15),
                0 0 80px rgba(255,0,255,.08);
            z-index:2;
            animation:show 1s ease;
        }

        @keyframes show{
            from{
                opacity:0;
                transform:translateY(40px) scale(.9);
            }
            to{
                opacity:1;
                transform:translateY(0) scale(1);
            }
        }

        .logo{
            text-align:center;
            margin-bottom:25px;
        }

        .logo h1{
            font-family:'Orbitron',sans-serif;
            color:white;
            font-size:34px;
            letter-spacing:3px;
            text-shadow:
                0 0 10px #00f7ff,
                0 0 25px #00f7ff;
        }

        .logo p{
            color:#cfd8ff;
            margin-top:8px;
            font-size:13px;
            letter-spacing:2px;
        }

        .success{
            background:rgba(0,255,100,.15);
            border:1px solid #00ff99;
            color:#caffdf;
            padding:14px;
            border-radius:15px;
            margin-bottom:20px;
        }

        .error-box{
            background:rgba(255,0,0,.15);
            border:1px solid #ff4d4d;
            padding:15px;
            border-radius:15px;
            margin-bottom:20px;
            color:white;
        }

        .error-box ul{
            padding-left:20px;
        }

        .input-group{
            margin-bottom:22px;
            position:relative;
        }

        .input-group label{
            display:block;
            margin-bottom:10px;
            color:#dbe4ff;
            font-size:14px;
            font-weight:500;
        }

        .input-group input,
        .input-group select{
            width:100%;
            padding:16px;
            border:none;
            border-radius:18px;
            outline:none;
            background:rgba(255,255,255,.08);
            color:white;
            font-size:15px;
            transition:.4s;
            border:1px solid transparent;
        }

        .input-group input::placeholder{
            color:#b8c0e0;
        }

        .input-group input:focus,
        .input-group select:focus{
            border:1px solid #00f7ff;
            background:rgba(255,255,255,.12);
            box-shadow:
                0 0 15px rgba(0,247,255,.4),
                0 0 30px rgba(0,247,255,.2);
            transform:scale(1.02);
        }

        select option{
            color:black;
        }

        .checkbox{
            display:flex;
            align-items:center;
            gap:12px;
            margin-bottom:25px;
            color:#dbe4ff;
            font-size:14px;
        }

        .checkbox input{
            width:18px;
            height:18px;
            accent-color:#00f7ff;
        }

        button{
            width:100%;
            padding:16px;
            border:none;
            border-radius:18px;
            background:linear-gradient(135deg,#00f7ff,#7a00ff,#ff00ea);
            background-size:300% 300%;
            color:white;
            font-size:17px;
            font-weight:600;
            cursor:pointer;
            transition:.4s;
            animation:gradientMove 5s ease infinite;
            letter-spacing:1px;
        }

        @keyframes gradientMove{
            0%{
                background-position:0% 50%;
            }
            50%{
                background-position:100% 50%;
            }
            100%{
                background-position:0% 50%;
            }
        }

        button:hover{
            transform:translateY(-3px) scale(1.02);
            box-shadow:
                0 0 20px rgba(0,247,255,.5),
                0 0 40px rgba(255,0,234,.3);
        }

        .footer{
            text-align:center;
            margin-top:25px;
            color:#b8c0e0;
            font-size:13px;
            letter-spacing:1px;
        }

        .glow-line{
            width:100%;
            height:2px;
            margin:20px 0;
            background:linear-gradient(to right,transparent,#00f7ff,transparent);
            box-shadow:0 0 20px #00f7ff;
        }

        @media(max-width:500px){

            .container{
                width:92%;
                padding:30px 25px;
            }

            .logo h1{
                font-size:28px;
            }

        }
    </style>
</head>

<body>

    <!-- partículas -->
    <div class="particles">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>

    <div class="container">

        <div class="logo">
            <h1>REGISTRO DE ESTUDIANTES</h1>
            <p>SISTEMA DE ACCESO ESTUDIANTIL</p>
        </div>

        <div class="glow-line"></div>

        @if(session('success'))

            <div class="success">

                {{ session('success') }}

            </div>

        @endif

        @if ($errors->any())

            <div class="error-box">

                <ul>

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form action="{{ url('/register') }}" method="POST">

            @csrf

            <div class="input-group">

                <label for="name">

                    Nombre Completo

                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Ingrese su nombre"
                    required
                >

            </div>

            <div class="input-group">

                <label for="email">

                    Correo Electrónico

                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="ejemplo@gmail.com"
                    required
                >

            </div>

            <div class="input-group">

                <label for="password">

                    Contraseña

                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="********"
                    required
                >

            </div>

            <div class="input-group">

                <label for="password_confirmation">

                    Confirmar Contraseña

                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="********"
                    required
                >

            </div>

            <div class="input-group">

                <label for="career_id">

                    Seleccione su Carrera

                </label>

                <select name="career_id" id="career_id" required>

                    <option value="">

                        -- Seleccione una carrera --

                    </option>

                    @foreach($careers as $career)

                        <option value="{{ $career->id }}">

                            {{ $career->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="checkbox">

                <input
                    type="checkbox"
                    name="terms_accepted"
                    id="terms_accepted"
                    required
                >

                <label for="terms_accepted">

                    Acepto los términos y condiciones

                </label>

            </div>

            <button type="submit">

                REGISTRAR USUARIO

            </button>

        </form>

        <div class="footer">

            © Sistema de Registro de Estudiantes

        </div>

    </div>

</body>

</html>