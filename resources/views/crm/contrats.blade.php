<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PSI AFRICA - Signature Électronique Automatisée</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    
    <style>
        :root {
            --psi-blue: #0A2463;
            --psi-gold: #D4AF37;
            --psi-light: #F8F9FA;
            --psi-dark: #1A1A1A;
        }
        
        body {
            background: linear-gradient(135deg, var(--psi-light) 0%, #e6e9f0 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        
        .navbar-psi {
            background: var(--psi-blue) !important;
            border-bottom: 3px solid var(--psi-gold);
        }
        
        .logo-container {
            background: white;
            padding: 10px 20px;
            border-radius: 8px;
            margin-right: 15px;
        }
        
        .card-psi {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(10, 36, 99, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card-psi:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(10, 36, 99, 0.15);
        }
        
        .btn-psi-primary {
            background: var(--psi-blue);
            border-color: var(--psi-blue);
            color: white;
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 8px;
        }
        
        .btn-psi-primary:hover {
            background: #08318a;
            border-color: #08318a;
            transform: translateY(-2px);
        }
        
        .btn-psi-secondary {
            background: var(--psi-gold);
            border-color: var(--psi-gold);
            color: var(--psi-dark);
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 8px;
        }
        
        .btn-psi-secondary:hover {
            background: #c19b2c;
            border-color: #c19b2c;
            transform: translateY(-2px);
        }
        
        .signature-pad {
            border: 2px dashed #dee2e6;
            background: #f8f9fa;
            cursor: crosshair;
            border-radius: 8px;
            width: 100%;
            height: 200px;
        }
        
        .contrat-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border-left: 4px solid var(--psi-gold);
            padding: 30px;
            margin: 20px 0;
        }
        
        .section {
            display: none;
        }
        
        .active-section {
            display: block;
            animation: fadeIn 0.5s ease-in;
        }
        
        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }
        
        .progress-steps::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 2px;
            background: #e9ecef;
            z-index: 0;
        }
        
        .progress-step {
            position: relative;
            flex: 1;
            text-align: center;
            z-index: 1;
        }
        
        .progress-step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            border: 2px solid #dee2e6;
            margin: 0 auto 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #6c757d;
        }
        
        .progress-step.active .progress-step-circle {
            background: var(--psi-blue);
            border-color: var(--psi-blue);
            color: white;
        }
        
        .progress-step.completed .progress-step-circle {
            background: var(--psi-gold);
            border-color: var(--psi-gold);
            color: white;
        }
        
        .contrat-article {
            margin-bottom: 25px;
        }
        
        .contrat-article h4 {
            color: var(--psi-blue);
            margin-bottom: 15px;
            font-size: 1.1rem;
            font-weight: 600;
        }
        
        .signature-section {
            margin-top: 50px;
            border-top: 1px solid #000;
            padding-top: 20px;
        }
        
        .signature-table {
            width: 100%;
        }
        
        .signature-table td {
            width: 50%;
            vertical-align: top;
            text-align: center;
            padding: 20px;
        }
        
        .signature-line {
            border-top: 1px solid #000;
            margin: 50px auto 10px;
            width: 80%;
        }
        
        .footer-info {
            text-align: center;
            margin-top: 30px;
        }
        
        .legal-mention {
            margin-top: 30px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
            font-size: 0.9em;
        }
        
        .fiche-field {
            border-bottom: 1px dashed #ccc;
            min-height: 25px;
            margin-bottom: 5px;
            padding: 2px 5px;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .form-control:focus {
            border-color: var(--psi-blue);
            box-shadow: 0 0 0 0.2rem rgba(10, 36, 99, 0.25);
        }
        
        .montant-lettres {
            font-style: italic;
            color: var(--psi-blue);
            font-weight: 500;
        }
        
        .pdf-preview {
            border: 2px solid #dee2e6;
            border-radius: 8px;
            min-height: 500px;
            background: white;
            padding: 20px;
            overflow: auto;
        }
        
        @media print {
            body * {
                visibility: hidden;
            }
            .pdf-preview, .pdf-preview * {
                visibility: visible;
            }
            .pdf-preview {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-psi">
        <div class="container-fluid">
            <div class="logo-container">
                <span style="font-weight: bold; color: var(--psi-blue); font-size: 1.2rem;">PSI AFRICA</span>
            </div>
            <span class="navbar-brand mb-0 h1">Système de Contrats Électroniques</span>
            <div class="ms-auto">
                <span class="text-white me-3">
                    <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                </span>
                <a href="{{ route('crm.index') }}" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-arrow-left"></i> Retour au CRM
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Progress Steps -->
        <div class="progress-steps">
            <div class="progress-step active" id="step-1-indicator">
                <div class="progress-step-circle">1</div>
                <small>Informations</small>
            </div>
            <div class="progress-step" id="step-2-indicator">
                <div class="progress-step-circle">2</div>
                <small>Prévisualisation</small>
            </div>
            <div class="progress-step" id="step-3-indicator">
                <div class="progress-step-circle">3</div>
                <small>Vérification</small>
            </div>
            <div class="progress-step" id="step-4-indicator">
                <div class="progress-step-circle">4</div>
                <small>Signature</small>
            </div>
            <div class="progress-step" id="step-5-indicator">
                <div class="progress-step-circle">5</div>
                <small>Finalisation</small>
            </div>
        </div>

        <!-- Section 1: Formulaire Client -->
        <div class="section active-section" id="section-client-form">
            <div class="card card-psi">
                <div class="card-body">
                    <h3 class="mb-4"><i class="bi bi-person-fill"></i> Informations du Client</h3>
                    <form id="clientForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Type de visa <span class="text-danger">*</span></label>
                                <select class="form-select" id="type_visa" required>
                                    <option value="">Sélectionner...</option>
                                    <option value="Visa Travail">Visa Travail</option>
                                    <option value="Visa Études">Visa Études</option>
                                    <option value="Visa Tourisme">Visa Tourisme</option>
                                    <option value="Visa Affaires">Visa Affaires</option>
                                    <option value="Visa Familial">Visa Familial</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pays de destination <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="pays_destination" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Nom <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nom" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Prénom(s) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="prenom" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Sexe <span class="text-danger">*</span></label>
                                <select class="form-select" id="sexe" required>
                                    <option value="">Sélectionner...</option>
                                    <option value="Masculin">Masculin</option>
                                    <option value="Féminin">Féminin</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date de naissance <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="date_naissance" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Lieu de naissance</label>
                                <input type="text" class="form-control" id="lieu_naissance">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Nationalité <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nationalite" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">État civil</label>
                                <select class="form-select" id="etat_civil">
                                    <option value="">Sélectionner...</option>
                                    <option value="Célibataire">Célibataire</option>
                                    <option value="Marié(e)">Marié(e)</option>
                                    <option value="Divorcé(e)">Divorcé(e)</option>
                                    <option value="Veuf(ve)">Veuf(ve)</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Profession</label>
                                <input type="text" class="form-control" id="profession">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Téléphone mobile <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="telephone_mobile" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Adresse complète</label>
                                <input type="text" class="form-control" id="adresse">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ville</label>
                                <input type="text" class="form-control" id="ville">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Montant total (FCFA) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="montant_total" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Mode de paiement</label>
                                <select class="form-select" id="mode_paiement">
                                    <option value="Espèces">Espèces</option>
                                    <option value="Virement bancaire">Virement bancaire</option>
                                    <option value="Mobile Money">Mobile Money</option>
                                    <option value="Échelonnement (45 jours après 1ère lettre)">Échelonnement</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Nom du conseiller</label>
                                <input type="text" class="form-control" id="nom_conseiller" value="{{ Auth::user()->name }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Lieu du contrat</label>
                                <input type="text" class="form-control" id="lieu_contrat" value="Abidjan">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date du contrat</label>
                                <input type="date" class="form-control" id="date_contrat" value="{{ date('Y-m-d') }}">
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-psi-primary">
                                <i class="bi bi-arrow-right"></i> Suivant
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Section 2: Prévisualisation -->
        <div class="section" id="section-preview">
            <div class="card card-psi">
                <div class="card-body">
                    <h3 class="mb-4"><i class="bi bi-eye-fill"></i> Prévisualisation du Contrat</h3>
                    <div id="contrat-preview" class="pdf-preview"></div>
                    <div class="text-end mt-4">
                        <button onclick="navigateToSection('section-client-form')" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Retour
                        </button>
                        <button onclick="navigateToSection('section-fiche-preview')" class="btn btn-psi-primary">
                            Voir la fiche <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Prévisualisation Fiche -->
        <div class="section" id="section-fiche-preview">
            <div class="card card-psi">
                <div class="card-body">
                    <h3 class="mb-4"><i class="bi bi-file-earmark-text-fill"></i> Prévisualisation de la Fiche</h3>
                    <div id="fiche-preview" class="pdf-preview"></div>
                    <div class="text-end mt-4">
                        <button onclick="navigateToSection('section-preview')" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Retour
                        </button>
                        <button onclick="navigateToSection('section-verify')" class="btn btn-psi-primary">
                            Continuer <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 4: Vérification -->
        <div class="section" id="section-verify">
            <div class="card card-psi">
                <div class="card-body">
                    <h3 class="mb-4"><i class="bi bi-check-circle-fill"></i> Vérification finale</h3>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Veuillez vérifier attentivement toutes les informations avant de procéder à la signature électronique.
                    </div>
                    
                    <div id="verification-summary"></div>

                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="confirmData">
                        <label class="form-check-label" for="confirmData">
                            Je certifie que toutes les informations fournies sont exactes et complètes
                        </label>
                    </div>

                    <div class="text-end mt-4">
                        <button onclick="navigateToSection('section-fiche-preview')" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Retour
                        </button>
                        <button onclick="proceedToSignature()" class="btn btn-psi-primary" id="proceedSignatureBtn" disabled>
                            Procéder à la signature <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 5: Signature -->
        <div class="section" id="section-signature">
            <div class="card card-psi">
                <div class="card-body">
                    <h3 class="mb-4"><i class="bi bi-pen-fill"></i> Signature Électronique</h3>
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <h5>Signature du Client</h5>
                            <canvas id="signaturePadClient" class="signature-pad"></canvas>
                            <button onclick="clearSignature('client')" class="btn btn-sm btn-outline-danger mt-2">
                                <i class="bi bi-x"></i> Effacer
                            </button>
                        </div>
                        <div class="col-md-6 mb-4">
                            <h5>Signature du Conseiller</h5>
                            <canvas id="signaturePadConseiller" class="signature-pad"></canvas>
                            <button onclick="clearSignature('conseiller')" class="btn btn-sm btn-outline-danger mt-2">
                                <i class="bi bi-x"></i> Effacer
                            </button>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button onclick="navigateToSection('section-verify')" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Retour
                        </button>
                        <button onclick="finalizeContract()" class="btn btn-success" id="finalizeBtn">
                            <i class="bi bi-check-circle"></i> Finaliser et sauvegarder
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 6: Succès -->
        <div class="section" id="section-success">
            <div class="card card-psi">
                <div class="card-body text-center">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                    <h3 class="mt-4">Contrat créé avec succès !</h3>
                    <p class="text-muted">Le contrat et la fiche ont été enregistrés dans le système.</p>
                    
                    <div class="mt-4">
                        <button onclick="downloadPDF('contrat')" class="btn btn-psi-primary">
                            <i class="bi bi-download"></i> Télécharger le Contrat PDF
                        </button>
                        <button onclick="downloadPDF('fiche')" class="btn btn-psi-secondary">
                            <i class="bi bi-download"></i> Télécharger la Fiche PDF
                        </button>
                        <a href="{{ route('crm.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Retour au CRM
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Variables globales
        let currentSection = 'section-client-form';
        let formData = {};
        let signaturePadClient, signaturePadConseiller;

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            // Initialiser les pads de signature
            initSignaturePads();

            // Gestionnaire du formulaire client
            document.getElementById('clientForm').addEventListener('submit', function(e) {
                e.preventDefault();
                collectFormData();
                generateContratPreview();
                navigateToSection('section-preview');
            });

            // Gestionnaire de la checkbox de confirmation
            document.getElementById('confirmData').addEventListener('change', function() {
                document.getElementById('proceedSignatureBtn').disabled = !this.checked;
            });
        });

        // Initialiser les pads de signature
        function initSignaturePads() {
            const canvasClient = document.getElementById('signaturePadClient');
            const canvasConseiller = document.getElementById('signaturePadConseiller');
            
            signaturePadClient = new SignaturePad(canvasClient);
            signaturePadConseiller = new SignaturePad(canvasConseiller);

            // Redimensionner les canvas
            resizeCanvas(canvasClient);
            resizeCanvas(canvasConseiller);
        }

        function resizeCanvas(canvas) {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
        }

        // Collecter les données du formulaire
        function collectFormData() {
            formData = {
                type_visa: document.getElementById('type_visa').value,
                pays_destination: document.getElementById('pays_destination').value,
                nom: document.getElementById('nom').value.toUpperCase(),
                prenom: document.getElementById('prenom').value,
                sexe: document.getElementById('sexe').value,
                date_naissance: document.getElementById('date_naissance').value,
                lieu_naissance: document.getElementById('lieu_naissance').value,
                nationalite: document.getElementById('nationalite').value,
                etat_civil: document.getElementById('etat_civil').value,
                profession: document.getElementById('profession').value,
                telephone_mobile: document.getElementById('telephone_mobile').value,
                email: document.getElementById('email').value,
                adresse: document.getElementById('adresse').value,
                ville: document.getElementById('ville').value,
                montant_total: parseFloat(document.getElementById('montant_total').value),
                mode_paiement: document.getElementById('mode_paiement').value,
                nom_conseiller: document.getElementById('nom_conseiller').value,
                lieu_contrat: document.getElementById('lieu_contrat').value,
                date_contrat: document.getElementById('date_contrat').value,
                montant_lettres: nombreEnLettres(parseFloat(document.getElementById('montant_total').value)),
                reliquat: parseFloat(document.getElementById('montant_total').value) / 2
            };
        }

        // Navigation entre sections
        function navigateToSection(sectionId) {
            // Masquer toutes les sections
            document.querySelectorAll('.section').forEach(section => {
                section.classList.remove('active-section');
            });

            // Afficher la section cible
            document.getElementById(sectionId).classList.add('active-section');

            // Mettre à jour les indicateurs de progression
            updateProgressIndicators(sectionId);

            // Générer les prévisualisations si nécessaire
            if (sectionId === 'section-fiche-preview') {
                generateFichePreview();
            } else if (sectionId === 'section-verify') {
                generateVerificationSummary();
            }

            currentSection = sectionId;
        }

        // Mettre à jour les indicateurs de progression
        function updateProgressIndicators(sectionId) {
            const steps = {
                'section-client-form': 1,
                'section-preview': 2,
                'section-fiche-preview': 2,
                'section-verify': 3,
                'section-signature': 4,
                'section-success': 5
            };

            const currentStep = steps[sectionId] || 1;

            // Réinitialiser tous les steps
            document.querySelectorAll('.progress-step').forEach((step, index) => {
                step.classList.remove('active', 'completed');
                if (index + 1 < currentStep) {
                    step.classList.add('completed');
                } else if (index + 1 === currentStep) {
                    step.classList.add('active');
                }
            });
        }

        // Générer la prévisualisation du contrat
        function generateContratPreview() {
            const html = genererContratHTML(formData);
            document.getElementById('contrat-preview').innerHTML = html;
        }

        // Générer la prévisualisation de la fiche
        function generateFichePreview() {
            const html = genererFicheHTML(formData);
            document.getElementById('fiche-preview').innerHTML = html;
        }

        // Générer le résumé de vérification
        function generateVerificationSummary() {
            const summary = `
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tr><th>Nom complet</th><td>${formData.prenom} ${formData.nom}</td></tr>
                        <tr><th>Type de visa</th><td>${formData.type_visa}</td></tr>
                        <tr><th>Pays</th><td>${formData.pays_destination}</td></tr>
                        <tr><th>Email</th><td>${formData.email}</td></tr>
                        <tr><th>Téléphone</th><td>${formData.telephone_mobile}</td></tr>
                        <tr><th>Montant total</th><td>${new Intl.NumberFormat('fr-FR').format(formData.montant_total)} FCFA</td></tr>
                        <tr><th>Mode de paiement</th><td>${formData.mode_paiement}</td></tr>
                        <tr><th>Conseiller</th><td>${formData.nom_conseiller}</td></tr>
                    </table>
                </div>
            `;
            document.getElementById('verification-summary').innerHTML = summary;
        }

        // Procéder à la signature
        function proceedToSignature() {
            if (!document.getElementById('confirmData').checked) {
                alert('Veuillez confirmer l\'exactitude des informations');
                return;
            }
            navigateToSection('section-signature');
        }

        // Effacer la signature
        function clearSignature(type) {
            if (type === 'client') {
                signaturePadClient.clear();
            } else {
                signaturePadConseiller.clear();
            }
        }

        // Finaliser le contrat
        function finalizeContract() {
            if (signaturePadClient.isEmpty()) {
                alert('La signature du client est requise');
                return;
            }

            if (signaturePadConseiller.isEmpty()) {
                alert('La signature du conseiller est requise');
                return;
            }

            // Ajouter les signatures aux données
            formData.signature_client = signaturePadClient.toDataURL();
            formData.signature_conseiller = signaturePadConseiller.toDataURL();

            // Envoyer au serveur
            saveToServer();
        }

        // Sauvegarder sur le serveur
        function saveToServer() {
            fetch('{{ route("crm.contrats.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    navigateToSection('section-success');
                } else {
                    alert('Erreur lors de la sauvegarde: ' + (data.message || 'Erreur inconnue'));
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Erreur de connexion au serveur');
            });
        }

        // Télécharger le PDF
        function downloadPDF(type) {
            const content = type === 'contrat' ? 
                document.getElementById('contrat-preview') : 
                document.getElementById('fiche-preview');

            html2canvas(content).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const pdf = new jspdf.jsPDF('p', 'mm', 'a4');
                const imgProps = pdf.getImageProperties(imgData);
                const pdfWidth = pdf.internal.pageSize.getWidth();
                const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;
                pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
                pdf.save(`${type}_${formData.nom}_${new Date().getTime()}.pdf`);
            });
        }

        // Générer le HTML du contrat
        function genererContratHTML(data) {
            return `
                <div class="contrat-content">
                    <div style="text-align: center; border-bottom: 2px solid #0A2463; padding-bottom: 20px; margin-bottom: 30px;">
                        <h1 style="color: #0A2463; margin-bottom: 5px;">CABINET CONSEILLER EXPERT (CCE)</h1>
                        <h2 style="color: #D4AF37; margin-bottom: 10px;">CONTRAT D'ASSISTANCE POUR DEMANDE DE VISA</h2>
                        <p><strong>N° Contrat: CONTRAT-${new Date().getFullYear()}-${Math.floor(Math.random() * 10000)}</strong></p>
                    </div>

                    <div style="margin-bottom: 30px;">
                        <p>Entre les soussignés :</p>
                        <p><strong>Le Cabinet Conseiller Expert (CCE)</strong>, cabinet spécialisé en conseil et assistance à l'immigration légale, représenté par <strong>${data.nom_conseiller || 'Le Responsable'}</strong>, ci-après désigné « le Cabinet »,</p>
                        <p><strong>D'une part,</strong></p>
                        <p>Et,</p>
                        <p><strong>Monsieur/Madame ${data.prenom} ${data.nom}</strong>, né(e) le ${new Date(data.date_naissance).toLocaleDateString('fr-FR')}, de nationalité <strong>${data.nationalite}</strong>, domicilié(e) à <strong>${data.adresse || 'Adresse non renseignée'}</strong>, ci-après désigné(e) « le Client »,</p>
                        <p><strong>D'autre part,</strong></p>
                    </div>

                    <div class="contrat-article">
                        <h4>Article 1 : Objet du contrat</h4>
                        <p>Le présent contrat a pour objet de définir les conditions dans lesquelles <strong>CCE</strong> fournira au Client :</p>
                        <ul>
                            <li>Une <strong>assistance administrative, documentaire et logistique</strong> dans le cadre de sa <strong>demande de visa</strong>.</li>
                            <li>Un <strong>accompagnement personnalisé</strong> pour la constitution du dossier, la prise de rendez-vous, la préparation à l'entretien et le suivi de la procédure jusqu'à la finale.</li>
                        </ul>
                        <p><strong>CCE</strong> agit uniquement comme <strong>cabinet de conseil et d'assistance</strong> et n'intervient pas dans la <strong>décision d'obtention du visa</strong>, celle-ci relevant exclusivement des autorités consulaires.</p>
                    </div>

                    <div class="contrat-article">
                        <h4>Article 2 : Nature des prestations</h4>
                        <p>Les prestations fournies par le Cabinet comprennent notamment :</p>
                        <ol>
                            <li>L'évaluation du profil et de l'éligibilité au visa demandé ;</li>
                            <li>L'assistance pour la constitution du dossier (formulaires, pièces, justificatifs, traduction) ;</li>
                            <li>La préparation à l'entretien consulaire (simulation, coaching, conseils personnalisés) ;</li>
                            <li>La prise de rendez-vous et le suivi administratif de la demande ;</li>
                            <li>Le conseil général sur les démarches liées au voyage (hébergement, assurance, billet d'avion, etc.).</li>
                        </ol>
                        <p>Toute prestation non mentionnée dans ce contrat fera l'objet d'un <strong>avenant</strong> ou d'un <strong>devis séparé</strong>.</p>
                    </div>

                    <div class="contrat-article">
                        <h4>Article 3 : Conditions financières</h4>
                        <p><strong>Montant total du contrat :</strong> ${new Intl.NumberFormat('fr-FR').format(data.montant_total || 0)} FCFA</p>
                        <p><strong>Soit en lettres :</strong> <em style="color: #0A2463;">${data.montant_lettres || 'N/A'} francs CFA</em></p>
                        
                        <p><strong>Modalités de paiement :</strong></p>
                        <ul>
                            <li><strong>Avance de 50% :</strong> ${new Intl.NumberFormat('fr-FR').format((data.montant_total || 0) / 2)} FCFA</li>
                            <li><strong>Reliquat de 50% (avant rendez-vous consulaire) :</strong> ${new Intl.NumberFormat('fr-FR').format((data.montant_total || 0) / 2)} FCFA</li>
                        </ul>
                        
                        <p><strong>Mode de paiement :</strong> ${data.mode_paiement || 'Échelonnement (45 jours après 1ère lettre)'}</p>
                    </div>

                    <div class="contrat-article">
                        <h4>Article 4 : Clause de non-remboursement</h4>
                        <p>Les frais versés à <strong>CCE</strong> sont <strong>strictement non remboursables</strong>, pour les raisons suivantes :</p>
                        <ul>
                            <li>Les prestations de conseil et d'assistance sont considérées comme <strong>démarrées dès l'ouverture du dossier</strong>.</li>
                            <li>Le Cabinet engage des ressources humaines, matérielles et administratives dès la signature du contrat.</li>
                            <li>Le résultat final (délivrance ou refus du visa) dépend <strong>exclusivement de la décision consulaire</strong>, indépendamment du Cabinet.</li>
                        </ul>
                        <p>Aucun remboursement ne sera accordé en cas :</p>
                        <ul>
                            <li>De refus de visa par les autorités consulaires ;</li>
                            <li>De retrait du dossier par le Client ;</li>
                            <li>De fourniture tardive, incomplète ou mensongère des documents par le Client ;</li>
                            <li>De non-présentation du Client au rendez-vous consulaire décroché par le Cabinet.</li>
                        </ul>
                    </div>

                    <div class="contrat-article">
                        <h4>Article 5 : Obligations du Cabinet</h4>
                        <p><strong>CCE</strong> s'engage à :</p>
                        <ul>
                            <li>Mettre en œuvre tous les moyens raisonnables pour assister le Client dans sa démarche ;</li>
                            <li>Conseiller le Client sur les meilleures pratiques et documents à fournir ;</li>
                            <li>Tenir le Client informé de l'avancement de son dossier ;</li>
                            <li>Respecter la confidentialité des informations communiquées par le Client.</li>
                        </ul>
                    </div>

                    <div class="contrat-article">
                        <h4>Article 6 : Obligations du Client</h4>
                        <p>Le Client s'engage à :</p>
                        <ul>
                            <li>Fournir des informations <strong>exactes, complètes et sincères</strong> ;</li>
                            <li>Remettre dans les délais tous les documents demandés par le Cabinet ;</li>
                            <li>Respecter les instructions du Cabinet concernant la procédure ;</li>
                            <li>Se présenter à l'entretien consulaire s'il est requis ;</li>
                            <li>Régler les échéances de paiement dans les délais convenus.</li>
                        </ul>
                    </div>

                    <div class="contrat-article">
                        <h4>Article 7 : Durée et résiliation</h4>
                        <p>Le présent contrat prend effet à la date de signature et reste valable jusqu'à la <strong>finalisation de la procédure de visa</strong> (obtention, refus ou abandon du dossier).</p>
                        <p>En cas de manquement grave aux obligations contractuelles, <strong>CCE</strong> se réserve le droit de résilier unilatéralement le contrat, sans restitution des sommes déjà versées.</p>
                    </div>

                    <div class="contrat-article">
                        <h4>Article 8 : Responsabilité et force majeure</h4>
                        <p><strong>CCE</strong> ne peut être tenu responsable de :</p>
                        <ul>
                            <li>La décision finale des autorités consulaires (octroi ou refus du visa) ;</li>
                            <li>Les retards imputables aux administrations ou aux consulats ;</li>
                            <li>Les erreurs, omissions ou fausses déclarations du Client ;</li>
                            <li>Les événements de force majeure (pandémie, fermeture de consulat, grève, catastrophe naturelle, etc.).</li>
                        </ul>
                    </div>

                    <div class="contrat-article">
                        <h4>Article 9 : Confidentialité</h4>
                        <p>Les deux parties s'engagent à <strong>respecter la confidentialité</strong> de toutes les informations échangées dans le cadre du présent contrat.</p>
                    </div>

                    <div class="contrat-article">
                        <h4>Article 10 : Clause de non-garantie de résultat</h4>
                        <p>Le Cabinet s'engage à <strong>mettre en œuvre tous les moyens possibles</strong> pour l'aboutissement du dossier, sans pour autant garantir l'obtention du visa.</p>
                        <p>Le Client reconnaît avoir compris que <strong>le résultat dépend de la décision souveraine des autorités consulaires.</strong></p>
                    </div>

                    <div class="contrat-article">
                        <h4>Article 11 : Juridiction compétente</h4>
                        <p>En cas de litige, les Parties s'engagent d'abord à rechercher une solution amiable.</p>
                        <p>À défaut, compétence expresse est attribuée aux tribunaux du ressort du <strong>siège social du Cabinet Conseiller Expert (CCE)</strong>.</p>
                    </div>

                    <div class="contrat-article">
                        <h4>Article 12 : Acceptation</h4>
                        <p>Le Client déclare avoir lu, compris et accepté sans réserve les termes du présent contrat, ainsi que les <strong>conditions générales d'assistance du Cabinet Conseiller Expert (CCE)</strong> annexées au document.</p>
                    </div>

                    <div style="margin-top: 50px; border-top: 1px solid #000; padding-top: 20px;">
                        <table style="width: 100%;">
                            <tr>
                                <td style="width: 50%; vertical-align: top; text-align: center;">
                                    <strong>Le Client</strong><br><br>
                                    ${data.prenom} ${data.nom}<br><br>
                                    _________________________<br>
                                    <em>Signature précédée de la mention « Lu et approuvé »</em>
                                </td>
                                <td style="width: 50%; vertical-align: top; text-align: center;">
                                    <strong>CABINET CONSEILLER EXPERT (CCE)</strong><br><br>
                                    ${data.nom_conseiller || 'Le Responsable'}<br><br>
                                    _________________________<br>
                                    <em>Cachet et signature</em>
                                </td>
                            </tr>
                        </table>
                        
                        <div style="text-align: center; margin-top: 30px;">
                            <p><strong>Fait à ${data.lieu_contrat || 'Abidjan'}, le ${new Date(data.date_contrat).toLocaleDateString('fr-FR')}</strong></p>
                            <p>En deux exemplaires originaux.</p>
                        </div>
                    </div>

                    <div style="margin-top: 30px; padding: 15px; background: #f8f9fa; border-radius: 5px; font-size: 0.9em;">
                        <p><strong>Mention légale :</strong> Document officiel généré électroniquement - Toute modification rend ce document nul.</p>
                        <p>Contrat généré le ${new Date().toLocaleDateString('fr-FR')} à ${new Date().toLocaleTimeString('fr-FR')}</p>
                    </div>
                </div>
            `;
        }

        // Générer le HTML de la fiche
        function genererFicheHTML(data) {
            return `
                <div class="contrat-content">
                    <div style="text-align: center; border-bottom: 2px solid #0A2463; padding-bottom: 20px; margin-bottom: 30px;">
                        <h1 style="color: #0A2463; margin-bottom: 5px;">CABINET CONSEILLER EXPERT (CCE)</h1>
                        <h2 style="color: #D4AF37; margin-bottom: 10px;">BULLETIN INDIVIDUEL D'INSCRIPTION</h2>
                        <p style="color: #666;">(À remplir en lettres majuscules -- Une case par lettre ou chiffre)</p>
                        <p><strong>N° Fiche: FICHE-${new Date().getFullYear()}-${Math.floor(Math.random() * 10000)}</strong></p>
                    </div>

                    <div class="contrat-article">
                        <h4>🧾 1. Informations personnelles</h4>
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="border: 1px solid #ddd; padding: 8px; width: 30%;"><strong>Type de visa souhaité</strong></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><div class="fiche-field">${data.type_visa}</div></td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid #ddd; padding: 8px;"><strong>Pays de destination</strong></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><div class="fiche-field">${data.pays_destination}</div></td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid #ddd; padding: 8px;"><strong>Nom</strong></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><div class="fiche-field">${data.nom}</div></td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid #ddd; padding: 8px;"><strong>Prénoms</strong></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><div class="fiche-field">${data.prenom}</div></td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid #ddd; padding: 8px;"><strong>Date et lieu de naissance</strong></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><div class="fiche-field">${new Date(data.date_naissance).toLocaleDateString('fr-FR')} à ${data.lieu_naissance || ''}</div></td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid #ddd; padding: 8px;"><strong>Nationalité</strong></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><div class="fiche-field">${data.nationalite}</div></td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid #ddd; padding: 8px;"><strong>Sexe</strong></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><div class="fiche-field">${data.sexe}</div></td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid #ddd; padding: 8px;"><strong>État civil</strong></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><div class="fiche-field">${data.etat_civil}</div></td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid #ddd; padding: 8px;"><strong>Profession actuelle</strong></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><div class="fiche-field">${data.profession}</div></td>
                            </tr>
                        </table>
                    </div>

                    <div class="contrat-article">
                        <h4>🏠 2. Coordonnées</h4>
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="border: 1px solid #ddd; padding: 8px; width: 30%;"><strong>Adresse complète</strong></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><div class="fiche-field">${data.adresse}</div></td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid #ddd; padding: 8px;"><strong>Ville / Commune</strong></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><div class="fiche-field">${data.ville}</div></td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid #ddd; padding: 8px;"><strong>Téléphone mobile</strong></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><div class="fiche-field">${data.telephone_mobile}</div></td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid #ddd; padding: 8px;"><strong>Adresse e-mail</strong></td>
                                <td style="border: 1px solid #ddd; padding: 8px;"><div class="fiche-field">${data.email}</div></td>
                            </tr>
                        </table>
                    </div>

                    <div class="contrat-article">
                        <h4>✍️ 3. Engagement du candidat</h4>
                        <p>Je soussigné(e) <strong>${data.prenom} ${data.nom}</strong>,</p>
                        <p>certifie sur l'honneur que les informations fournies sont exactes et sincères.</p>
                        <p>Je déclare avoir pris connaissance des <strong>conditions générales et financières</strong> du <strong>Cabinet Conseiller Expert (CCE)</strong> et les accepter sans réserve.</p>
                        
                        <div style="margin-top: 50px;">
                            <div style="float: left; width: 45%;">
                                <p>Fait à : <strong>${data.ville}</strong></p>
                                <p>Le : <strong>${new Date().toLocaleDateString('fr-FR')}</strong></p>
                            </div>
                            <div style="float: right; width: 45%; text-align: center;">
                                <p>Signature du candidat :</p>
                                <div style="margin-top: 60px; border-top: 1px solid #000; width: 80%; margin-left: auto; margin-right: auto;"></div>
                                <p><em>${data.prenom} ${data.nom}</em></p>
                            </div>
                            <div style="clear: both;"></div>
                        </div>
                    </div>

                    <div style="margin-top: 30px; padding: 15px; background: #f8f9fa; border-radius: 5px; font-size: 0.9em;">
                        <p><strong>CABINET CONSEILLER EXPERT (CCE) - Cabinet de conseil spécialisé en immigration légale</strong></p>
                        <p>Abidjan, Plateau | Tél: +225 27 20 00 00 00 | Email: contact@cce.com</p>
                        <p>Fiche générée le ${new Date().toLocaleDateString('fr-FR')} à ${new Date().toLocaleTimeString('fr-FR')}</p>
                    </div>
                </div>
            `;
        }

        // Convertir un nombre en lettres (français)
        function nombreEnLettres(nombre) {
            const unites = ['', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf'];
            const dizaines = ['', 'dix', 'vingt', 'trente', 'quarante', 'cinquante', 'soixante', 'soixante-dix', 'quatre-vingt', 'quatre-vingt-dix'];
            const exceptions = ['dix', 'onze', 'douze', 'treize', 'quatorze', 'quinze', 'seize'];

            if (nombre === 0) return 'zéro';
            if (nombre < 0) return 'moins ' + nombreEnLettres(-nombre);

            let resultat = '';

            // Millions
            if (nombre >= 1000000) {
                const millions = Math.floor(nombre / 1000000);
                resultat += nombreEnLettres(millions) + ' million' + (millions > 1 ? 's' : '') + ' ';
                nombre %= 1000000;
            }

            // Milliers
            if (nombre >= 1000) {
                const milliers = Math.floor(nombre / 1000);
                if (milliers === 1) {
                    resultat += 'mille ';
                } else {
                    resultat += nombreEnLettres(milliers) + ' mille ';
                }
                nombre %= 1000;
            }

            // Centaines
            if (nombre >= 100) {
                const centaines = Math.floor(nombre / 100);
                if (centaines === 1) {
                    resultat += 'cent ';
                } else {
                    resultat += unites[centaines] + ' cent ';
                }
                nombre %= 100;
            }

            // Dizaines et unités
            if (nombre >= 17 || nombre === 10) {
                const dizaine = Math.floor(nombre / 10);
                const unite = nombre % 10;
                resultat += dizaines[dizaine];
                if (unite > 0) {
                    resultat += unite === 1 && dizaine < 8 ? ' et ' : '-';
                    resultat += unites[unite];
                }
            } else if (nombre >= 10) {
                resultat += exceptions[nombre - 10];
            } else if (nombre > 0) {
                resultat += unites[nombre];
            }

            return resultat.trim();
        }
    </script>
</body>
</html>