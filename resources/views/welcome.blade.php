<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Générateur d'avis professionnels</title>
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
        
        <!-- Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            body {
                font-family: 'Inter', sans-serif;
                background: linear-gradient(135deg, #ef4444 0%, #991b1b 100%);
                min-height: 100vh;
                color: #1f2937;
                line-height: 1.6;
            }
            
            .container {
                min-height: 100vh;
                display: flex;
                padding: 0;
            }
            
            .form-section {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                padding: 3rem;
                width: 50%;
                border-right: 1px solid rgba(255, 255, 255, 0.2);
                animation: slideUp 0.6s ease-out;
                overflow-y: auto;
                max-height: 100vh;
            }
            
            .results-section {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                padding: 3rem;
                width: 50%;
                border-left: 1px solid rgba(255, 255, 255, 0.2);
                animation: slideUp 0.6s ease-out;
                overflow-y: auto;
                max-height: 100vh;
            }
            
            @keyframes slideUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .header {
                text-align: center;
                margin-bottom: 2.5rem;
            }
            
            .header h1 {
                font-size: 2.5rem;
                font-weight: 700;
                background: linear-gradient(135deg, #ef4444, #991b1b);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                margin-bottom: 0.5rem;
            }
            
            .header p {
                color: #6b7280;
                font-size: 1.1rem;
            }
            
            .form-group {
                margin-bottom: 1.5rem;
            }
            
            .form-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 1.5rem;
            }
            
            @media (max-width: 768px) {
                .container {
                    flex-direction: column;
                }
                
                .form-section,
                .results-section {
                    width: 100%;
                    border-right: none;
                    border-left: none;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
                }
                
                .form-row {
                    grid-template-columns: 1fr;
                }
            }
            
            .form-label {
                display: block;
                margin-bottom: 0.5rem;
                font-weight: 600;
                color: #374151;
                font-size: 0.95rem;
            }
            
            .form-input {
                width: 100%;
                padding: 1rem 1.25rem;
                border: 2px solid #e5e7eb;
                border-radius: 12px;
                font-size: 1rem;
                transition: all 0.3s ease;
                background: white;
            }
            
            .form-input:focus {
                outline: none;
                border-color: #ef4444;
                box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
                transform: translateY(-2px);
            }
            
            .form-input::placeholder {
                color: #9ca3af;
            }
            
            .btn {
                background: linear-gradient(135deg, #ef4444, #991b1b);
                color: white;
                border: none;
                padding: 1rem 2rem;
                border-radius: 12px;
                font-size: 1.1rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
            }
            
            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
            }
            
            .btn:active {
                transform: translateY(0);
            }
            
            .btn-container {
                text-align: center;
                margin-top: 2rem;
            }
            
            .error-message {
                background: #fef2f2;
                border: 1px solid #fecaca;
                color: #dc2626;
                padding: 1rem;
                border-radius: 12px;
                margin-bottom: 1.5rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }
            
            .success-message {
                background: #f0fdf4;
                border: 1px solid #bbf7d0;
                color: #16a34a;
                padding: 1rem;
                border-radius: 12px;
                margin-bottom: 1.5rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }
            
            .result-card {
                background: linear-gradient(135deg, #f8fafc, #f1f5f9);
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                padding: 2rem;
                margin-top: 0;
                animation: fadeIn 0.5s ease-out;
            }
            
            .empty-state {
                text-align: center;
                padding: 4rem 2rem;
                color: #6b7280;
            }
            
            .empty-state i {
                font-size: 4rem;
                color: #d1d5db;
                margin-bottom: 1rem;
            }
            
            .empty-state h3 {
                font-size: 1.5rem;
                font-weight: 600;
                margin-bottom: 0.5rem;
                color: #374151;
            }
            
            .empty-state p {
                font-size: 1.1rem;
                line-height: 1.6;
            }
            
            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .result-header {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                margin-bottom: 1rem;
                color: #991b1b;
                font-weight: 600;
            }
            
            .result-content {
                background: white;
                padding: 1.5rem;
                border-radius: 12px;
                border: 1px solid #e5e7eb;
                white-space: pre-line;
                line-height: 1.7;
                font-size: 1rem;
            }
            
            .loading {
                display: none;
                text-align: center;
                padding: 2rem;
            }
            
            .spinner {
                border: 3px solid #f3f4f6;
                border-top: 3px solid #ef4444;
                border-radius: 50%;
                width: 40px;
                height: 40px;
                animation: spin 1s linear infinite;
                margin: 0 auto 1rem;
            }
            
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            
            .features {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 1.5rem;
                margin-top: 2rem;
                padding-top: 2rem;
                border-top: 1px solid #e5e7eb;
            }
            
            .feature {
                text-align: center;
                padding: 1.5rem;
                background: rgba(239, 68, 68, 0.05);
                border-radius: 12px;
                border: 1px solid rgba(239, 68, 68, 0.1);
            }
            
            .feature i {
                font-size: 2rem;
                color: #ef4444;
                margin-bottom: 0.5rem;
            }
            
            .feature h3 {
                font-size: 1.1rem;
                font-weight: 600;
                margin-bottom: 0.5rem;
                color: #374151;
            }
            
            .feature p {
                color: #6b7280;
                font-size: 0.9rem;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <!-- Left Side - Form -->
            <div class="form-section">
                <div class="header">
                    <h1><i class="fas fa-star"></i> Générateur d'avis</h1>
                    <p>Créez des avis professionnels authentiques en quelques clics</p>
                </div>

                @if ($errors->any())
                    <div class="error-message">
                        <i class="fas fa-exclamation-triangle"></i>
                        <div>
                            <strong>Erreur :</strong>
                            <ul style="margin-top: 0.5rem; margin-left: 1rem;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('avis.generate') }}" id="avisForm">
                    @csrf

                    <div class="form-group">
                        <label for="societeAvis" class="form-label">
                            <i class="fas fa-building"></i> Société / Service à évaluer
                        </label>
                        <input 
                            id="societeAvis" 
                            name="societeAvis" 
                            type="text" 
                            required 
                            maxlength="200" 
                            value="{{ old('societeAvis') }}" 
                            class="form-input" 
                            placeholder="Ex: Restaurant Le Gourmet, Cabinet d'avocats Martin..." 
                        />
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="nom" class="form-label">
                                <i class="fas fa-user"></i> Votre nom
                            </label>
                            <input 
                                id="nom" 
                                name="nom" 
                                type="text" 
                                required 
                                maxlength="100" 
                                value="{{ old('nom') }}" 
                                class="form-input" 
                                placeholder="Ex: Jean Dupont" 
                            />
                        </div>

                        <div class="form-group">
                            <label for="fonction" class="form-label">
                                <i class="fas fa-briefcase"></i> Votre fonction
                            </label>
                            <input 
                                id="fonction" 
                                name="fonction" 
                                type="text" 
                                required 
                                maxlength="120" 
                                value="{{ old('fonction') }}" 
                                class="form-input" 
                                placeholder="Ex: Directeur Marketing" 
                            />
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="societe" class="form-label">
                                <i class="fas fa-building"></i> Votre société
                            </label>
                            <input 
                                id="societe" 
                                name="societe" 
                                type="text" 
                                required 
                                maxlength="150" 
                                value="{{ old('societe') }}" 
                                class="form-input" 
                                placeholder="Ex: Entreprise ABC" 
                            />
                        </div>

                        <div class="form-group">
                            <label for="metier" class="form-label">
                                <i class="fas fa-tools"></i> Métier (optionnel)
                            </label>
                            <input 
                                id="metier" 
                                name="metier" 
                                type="text" 
                                maxlength="100" 
                                value="{{ old('metier', 'professionnel') }}" 
                                class="form-input" 
                                placeholder="Ex: consultant, avocat, médecin..." 
                            />
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="lang" class="form-label">
                            <i class="fas fa-language"></i> Langue (optionnel)
                        </label>
                        <input 
                            id="lang" 
                            name="lang" 
                            type="text" 
                            maxlength="50" 
                            value="{{ old('lang', 'français') }}" 
                            class="form-input" 
                            placeholder="Ex: français, anglais, espagnol..." 
                        />
                    </div>

                    <div class="btn-container">
                        <button type="submit" class="btn" id="submitBtn">
                            <i class="fas fa-magic"></i>
                            Générer 50 avis professionnels
                        </button>
                    </div>
                </form>

                <div class="loading" id="loading">
                    <div class="spinner"></div>
                    <p>Génération en cours... Veuillez patienter</p>
                </div>

                <div class="features">
                    <div class="feature">
                        <i class="fas fa-rocket"></i>
                        <h3>Génération rapide</h3>
                        <p>50 avis professionnels en quelques secondes</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-shield-alt"></i>
                        <h3>Authentique</h3>
                        <p>Contenu unique et crédible</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-palette"></i>
                        <h3>Personnalisable</h3>
                        <p>Adapté à votre secteur d'activité</p>
                    </div>
                </div>
            </div>

            <!-- Right Side - Results -->
            <div class="results-section">
                @if (session('avis'))
                    <div class="result-card">
                        <div class="result-header">
                            <i class="fas fa-check-circle"></i>
                            <span>Avis généré avec succès !</span>
                        </div>
                        <div class="result-content">
                            {{ session('avis') }}
                        </div>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-file-alt"></i>
                        <h3>Résultats</h3>
                        <p>Remplissez le formulaire et générez vos avis professionnels</p>
                    </div>
                @endif
            </div>
        </div>

        <script>
            document.getElementById('avisForm').addEventListener('submit', function() {
                document.getElementById('submitBtn').style.display = 'none';
                document.getElementById('loading').style.display = 'block';
            });
        </script>
    </body>
</html>
