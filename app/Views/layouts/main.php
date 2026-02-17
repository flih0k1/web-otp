<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Simple Note App - UAI' ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --uai-blue: #007bff;
            --uai-dark-blue: #0056b3;
            --uai-light-blue: #e3f2fd;
        }
        
        body {
            background: linear-gradient(135deg, var(--uai-light-blue) 0%, #ffffff 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
        
        .card {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 123, 255, 0.1);
            border-radius: 15px;
        }
        
        .btn-primary {
            background: var(--uai-blue);
            border-color: var(--uai-blue);
            border-radius: 25px;
            padding: 10px 30px;
        }
        
        .btn-primary:hover {
            background: var(--uai-dark-blue);
            border-color: var(--uai-dark-blue);
        }
        
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
        }
        
        .form-control:focus {
            border-color: var(--uai-blue);
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        .uai-header {
            background: linear-gradient(135deg, var(--uai-blue) 0%, var(--uai-dark-blue) 100%);
            color: white;
            padding: 20px 0;
            margin-bottom: 30px;
        }
        
        .note-card {
            transition: transform 0.2s;
        }
        
        .note-card:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <?= $this->renderSection('content') ?>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Auto hide alerts -->
    <script>
        // setTimeout(function() {
        //     const alerts = document.querySelectorAll('.alert');
        //     alerts.forEach(function(alert) {
        //         const bsAlert = new bootstrap.Alert(alert);
        //         bsAlert.close();
        //     });
        // }, 5000);
    </script>
    
    <?= $this->renderSection('scripts') ?>
</body>
</html>