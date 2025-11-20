<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Universidad - Sistema Académico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body{
            padding: auto;
            margin: 0;
            100vh: 100%;
        }
        .navbar {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            box-shadow: 0 2px 10px rgba(98, 114, 195, 0.2);
            padding: 0.8rem 0;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        .nav-link {
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-radius: 6px;
            transition: all 0.2s ease;
            margin: 0 0.1rem;
        }
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
        }
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .container { 
            flex: 1; 
        }
        .main-content {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 2rem;
            margin: 1.5rem auto;
        }
        @media (max-width: 768px) {
            .navbar-collapse {
                background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
                border-radius: 6px;
                margin-top: 1rem;
                padding: 1rem;
            }
            .main-content { 
                padding: 1.5rem;
                margin: 1rem auto;
            }
        }

        /* Estilos del footer */
        footer {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            margin-top: auto;
        }
        .footer-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .footer-left h6 {
            font-size: 16px;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
        }
        .footer-left p {
            font-size: 14px;
            margin: 0;
        }
        .footer-right p {
            font-size: 14px;
            margin: 0;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .footer-container {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <div class="d-flex align-items-center text-white">
                <i class="fa-solid fa-school me-2"></i>
                <a class="navbar-brand mb-0" href="{{ url('/') }}">Universidad</a>
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-2">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('horarios.index') }}">
                            <i class="fa-solid fa-calendar-days me-2"></i>
                            Horarios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('estudiantes.index') }}">
                            <i class="fa-solid fa-users me-2"></i> 
                            Estudiantes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('docentes.index') }}">
                            <i class="fa-solid fa-chalkboard-user me-2"></i>
                            Docentes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('asignaturas.index') }}">
                            <i class="fa-solid fa-book me-2"></i> 
                            Asignaturas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('admin.dashboard') }}">
                            <i class="fa-solid fa-arrow-left me-2"></i>
                            Volver
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="main-content">
            @yield('content')
        </div>
    </div>

    <footer>
        <div class="footer-container">
            <div class="footer-left">
                <h6><i class="fa-solid fa-school me-2"></i> Universidad</h6>
                <p class="mb-0 small">Sistema de gestión académica</p>
            </div>
            <div class="footer-right">
                <p class="mb-0 small">&copy; Todos los derechos reservados</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>