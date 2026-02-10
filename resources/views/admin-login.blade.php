<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Accès Administrateur - CloudStorage</title>
    
    <!-- Bootstrap 5.3 avec thème sombre -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --bs-primary: #FFD700;
            --bs-secondary: #001F3F;
            --bs-success: #28a745;
            --bs-info: #17a2b8;
            --bs-warning: #ffc107;
            --bs-danger: #dc3545;
            --bs-light: #f8f9fa;
            --bs-dark: #212529;
            --gradient-primary: linear-gradient(135deg, #FFD700 0%, #001F3F 100%);
            --gradient-gold: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            --gradient-blue: linear-gradient(135deg, #001F3F 0%, #0056b3 100%);
        }
        
        body {
            background: var(--gradient-blue);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .auth-container {
            max-width: 500px;
            width: 100%;
            margin: 0 auto;
        }
        
        .auth-card {
            background: rgba(33, 37, 41, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            border: 2px solid var(--bs-primary);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        
        .auth-card:hover {
            transform: translateY(-5px);
        }
        
        .auth-header {
            background: var(--gradient-gold);
            padding: 2.5rem 2rem;
            text-align: center;
        }
        
        .auth-icon {
            font-size: 4rem;
            color: var(--bs-secondary);
            margin-bottom: 1rem;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.2));
        }
        
        .auth-title {
            color: var(--bs-secondary);
            font-weight: 800;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        
        .auth-subtitle {
            color: rgba(0, 31, 63, 0.9);
            font-weight: 500;
        }
        
        .auth-body {
            padding: 2.5rem;
        }
        
        .auth-tabs {
            border-bottom: 2px solid rgba(255, 215, 0, 0.2);
            margin-bottom: 2rem;
        }
        
        .nav-link {
            color: #adb5bd;
            font-weight: 600;
            padding: 0.8rem 1.5rem;
            border: none;
            background: none;
            transition: all 0.3s;
        }
        
        .nav-link:hover {
            color: var(--bs-primary);
        }
        
        .nav-link.active {
            color: var(--bs-primary);
            border-bottom: 3px solid var(--bs-primary);
            background: rgba(255, 215, 0, 0.1);
        }
        
        .form-label {
            color: var(--bs-primary);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .input-group {
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 1.5rem;
        }
        
        .input-group-text {
            background: var(--bs-secondary);
            border: 2px solid var(--bs-primary);
            border-right: none;
            color: var(--bs-primary);
            font-weight: 600;
        }
        
        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid var(--bs-primary);
            border-left: none;
            color: white;
            padding: 0.9rem;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-color: var(--bs-warning);
            box-shadow: 0 0 0 0.25rem rgba(255, 215, 0, 0.25);
        }
        
        .form-control::placeholder {
            color: #adb5bd;
        }
        
        .password-field {
            background: rgba(255, 215, 0, 0.1);
            color: var(--bs-warning);
            font-weight: 700;
            letter-spacing: 2px;
        }
        
        .password-note {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 0.5rem;
        }
        
        .btn-auth {
            background: var(--gradient-gold);
            border: none;
            color: var(--bs-secondary);
            font-weight: 700;
            padding: 1rem;
            border-radius: 15px;
            transition: all 0.3s;
            width: 100%;
            font-size: 1.1rem;
            margin-top: 1rem;
        }
        
        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 215, 0, 0.3);
            color: var(--bs-secondary);
        }
        
        .alert {
            border-radius: 15px;
            border: none;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            color: #f8d7da;
            border-left: 4px solid #dc3545;
        }
        
        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            color: #d4edda;
            border-left: 4px solid #28a745;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .auth-container {
                max-width: 100%;
            }
            
            .auth-header {
                padding: 2rem 1.5rem;
            }
            
            .auth-body {
                padding: 2rem 1.5rem;
            }
            
            .auth-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <!-- En-tête -->
            <div class="auth-header">
                <div class="auth-icon">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <h1 class="auth-title">Accès Administrateur</h1>
                <p class="auth-subtitle">CloudStorage - Panneau de contrôle</p>
            </div>
            
            <!-- Corps -->
            <div class="auth-body">
                <!-- Tabs -->
                <ul class="nav nav-tabs auth-tabs" id="authTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="login-tab" data-bs-toggle="tab" 
                                data-bs-target="#login" type="button" role="tab">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Connexion
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="register-tab" data-bs-toggle="tab" 
                                data-bs-target="#register" type="button" role="tab">
                            <i class="bi bi-person-plus me-2"></i>Inscription
                        </button>
                    </li>
                </ul>
                
                <!-- Tab Content -->
                <div class="tab-content" id="authTabsContent">
                    
                    <!-- Login Tab -->
                    <div class="tab-pane fade show active" id="login" role="tabpanel">
                        <div id="loginAlert" class="alert alert-danger d-none"></div>
                        
                        <form id="loginForm">
                            @csrf
                            
                            <div class="mb-3">
                                <label class="form-label">Adresse Email</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" id="loginEmail" class="form-control" 
                                           placeholder="admin@exemple.com" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">Mot de passe</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-key"></i>
                                    </span>
                                    <input type="password" id="loginPassword" class="form-control password-field" 
                                           value="424744" readonly>
                                    <button class="btn btn-outline-warning" type="button" id="toggleLoginPassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="password-note">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Mot de passe système fixe pour tous les administrateurs
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-auth">
                                <i class="bi bi-box-arrow-in-right me-2"></i>
                                Se connecter
                            </button>
                        </form>
                    </div>
                    
                    <!-- Register Tab -->
                    <div class="tab-pane fade" id="register" role="tabpanel">
                        <div id="registerAlert" class="alert alert-danger d-none"></div>
                        
                        <form id="registerForm">
                            @csrf
                            
                            <div class="mb-3">
                                <label class="form-label">Nom complet</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" id="registerName" class="form-control" 
                                           placeholder="Votre nom et prénom" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Adresse Email</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" id="registerEmail" class="form-control" 
                                           placeholder="votre@email.com" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">Mot de passe</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" id="registerPassword" class="form-control password-field" 
                                           value="424744" readonly>
                                    <button class="btn btn-outline-warning" type="button" id="toggleRegisterPassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                
                                <div class="alert alert-warning mt-3">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <strong>Attention :</strong> Ce mot de passe est fixe et ne peut pas être modifié.
                                    Il s'agit du code d'accès universel au panneau d'administration.
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-auth">
                                <i class="bi bi-check-circle me-2"></i>
                                Créer le compte
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Message d'information -->
                <div class="text-center mt-4">
                    <p class="text-muted small">
                        <i class="bi bi-info-circle me-1"></i>
                        Pour toute assistance, contactez l'administrateur système
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle password visibility
        document.addEventListener('DOMContentLoaded', function() {
            const toggleLoginBtn = document.getElementById('toggleLoginPassword');
            const toggleRegisterBtn = document.getElementById('toggleRegisterPassword');
            
            if (toggleLoginBtn) {
                toggleLoginBtn.addEventListener('click', function() {
                    const passwordField = document.getElementById('loginPassword');
                    const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordField.setAttribute('type', type);
                    this.innerHTML = type === 'password' ? 
                        '<i class="bi bi-eye"></i>' : 
                        '<i class="bi bi-eye-slash"></i>';
                });
            }
            
            if (toggleRegisterBtn) {
                toggleRegisterBtn.addEventListener('click', function() {
                    const passwordField = document.getElementById('registerPassword');
                    const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordField.setAttribute('type', type);
                    this.innerHTML = type === 'password' ? 
                        '<i class="bi bi-eye"></i>' : 
                        '<i class="bi bi-eye-slash"></i>';
                });
            }
            
            // Formulaire de connexion
            document.getElementById('loginForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const email = document.getElementById('loginEmail').value;
                const alertDiv = document.getElementById('loginAlert');
                
                if (!email) {
                    showAlert(alertDiv, 'Veuillez entrer votre email', 'danger');
                    return;
                }
                
                try {
                    const response = await fetch('{{ route("login.admin") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ 
                            email: email,
                            password: '424744'
                        })
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        showAlert(alertDiv, 'Connexion réussie ! Redirection...', 'success');
                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 1000);
                    } else {
                        showAlert(alertDiv, data.message || 'Email incorrect', 'danger');
                    }
                    
                } catch (error) {
                    console.error('Erreur:', error);
                    showAlert(alertDiv, 'Erreur de connexion au serveur', 'danger');
                }
            });
            
            // Formulaire d'inscription
            document.getElementById('registerForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const name = document.getElementById('registerName').value;
                const email = document.getElementById('registerEmail').value;
                const alertDiv = document.getElementById('registerAlert');
                
                if (!name || !email) {
                    showAlert(alertDiv, 'Veuillez remplir tous les champs', 'danger');
                    return;
                }
                
                try {
                    const response = await fetch('{{ route("register.admin") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ 
                            name: name,
                            email: email,
                            password: '424744'
                        })
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        showAlert(alertDiv, 'Compte créé avec succès ! Redirection...', 'success');
                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 1500);
                    } else {
                        showAlert(alertDiv, data.message || 'Erreur lors de la création', 'danger');
                    }
                    
                } catch (error) {
                    console.error('Erreur:', error);
                    showAlert(alertDiv, 'Erreur de connexion au serveur', 'danger');
                }
            });
        });
        
        function showAlert(alertDiv, message, type) {
            alertDiv.textContent = message;
            alertDiv.className = `alert alert-${type}`;
            alertDiv.classList.remove('d-none');
            
            setTimeout(() => {
                alertDiv.classList.add('d-none');
            }, 5000);
        }
        
        // Changer automatiquement d'onglet en cas d'erreur d'email
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('tab') === 'register') {
            const registerTab = new bootstrap.Tab(document.getElementById('register-tab'));
            registerTab.show();
        }
    </script>
</body>
</html>