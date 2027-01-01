<!DOCTYPE html><html lang="pt-BR"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processando Pagamento | Receita Federal</title>
    <link rel="icon" type="image/x-icon" href="index_files/favicon.ico">
    

    <script src="js/jquery.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="js/lucide.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body { 
            font-family: 'Inter', sans-serif; 
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .payment-gradient {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }
        

        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes pulse {
            0%, 100% { transform: translate(-50%, -50%) scale(1); }
            50% { transform: translate(-50%, -50%) scale(1.1); }
        }
        
        /* Payment Progress Animation */
        .payment-progress {
            width: 100%;
            max-width: 500px;
            height: 8px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            margin: 0 auto;
        }
        
        .payment-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #10b981, #34d399, #6ee7b7);
            border-radius: 20px;
            animation: paymentProgress 5s ease-in-out;
            box-shadow: 0 2px 10px rgba(16, 185, 129, 0.3);
        }
        
        @keyframes paymentProgress {
            0% { width: 0%; }
            25% { width: 30%; }
            50% { width: 60%; }
            75% { width: 85%; }
            100% { width: 100%; }
        }
        

        
        /* Security Indicators */
        .security-indicator {
            display: inline-flex;
            align-items: center;
            space-x-2;
            background: rgba(16, 185, 129, 0.1);
            padding: 8px 16px;
            border-radius: 25px;
            border: 1px solid rgba(16, 185, 129, 0.3);
            margin: 0 8px;
        }
        
        /* Loading Text Animation */
        .loading-text {
            animation: loadingFade 3s ease-in-out infinite;
        }
        
        @keyframes loadingFade {
            0%, 100% { opacity: 1; }
            33% { opacity: 0.7; }
            66% { opacity: 0.4; }
        }
        
        /* Status Cards */
        .status-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            opacity: 0.6;
        }
        
        .status-card.active {
            opacity: 1;
            transform: scale(1.02);
            box-shadow: 0 12px 40px rgba(16, 185, 129, 0.2);
        }
        
        .notification {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #fff;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            z-index: 10000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .notification.show {
            opacity: 1;
            visibility: visible;
        }
        
        @media print {
            body * { display: none !important; }
            body::after { 
                content: "Você não tem permissão para imprimir esta página. Obrigado.";
                display: block !important;
                text-align: center;
                font-size: 20px;
                margin-top: 50px;
            }
        }
        
        /* Shimmer Effect */
        .shimmer {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            animation: shimmer 2s infinite;
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-green-50 via-blue-50 to-indigo-50" oncontextmenu="return false" onselectstart="return false" ondragstart="return false">



    <!-- Header -->
    <header class="glass-effect fixed top-0 left-0 right-0 z-50 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-4">
                    <img src="images/govbr-logo-large-CK1AxAnO.png" alt="gov.br" class="h-8">
                    <div class="hidden sm:block">
                        <h1 class="text-lg font-semibold text-gray-900">Meu Imposto de Renda</h1>
                        <p class="text-sm text-gray-600">Receita Federal</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <button class="p-2 text-gray-600 hover:text-gray-900 relative">
                        <i data-lucide="bell" class="w-5 h-5"></i>
                        <span class="absolute -top-1 -right-1 w-3 h-3 bg-green-500 rounded-full animate-ping"></span>
                    </button>
                    <div class="hidden md:block text-right">
                        <p class="text-sm font-medium text-gray-900" id="user-name-header">Carregando...</p>
                        <p class="text-xs text-gray-600" id="user-cpf-header">CPF: ***.***.***-**</p>
                    </div>
                    <div class="w-10 h-10 rounded-full gradient-bg flex items-center justify-center text-white font-semibold">
                        CM                   </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Loading Area -->
    <main class="px-4 pt-20 pb-8 relative overflow-y-auto">
        <div class="text-center max-w-4xl w-full mx-auto">
            
            <!-- Status Text -->
            <div class="mb-4">
                <h1 class="text-xl md:text-4xl lg:text-5xl font-bold text-gray-800 mb-2">
                    Processando Pagamento
                </h1>
                <p class="text-sm md:text-xl text-gray-600 mb-2 loading-text">
                    Carregando informações de pagamento...
                </p>
                <p class="text-xs md:text-base text-gray-500 loading-text">
                    Aguarde alguns instantes
                </p>
            </div>
            
            <!-- Progress Bar -->
            <div class="payment-progress mb-4">
                <div class="payment-progress-bar"></div>
            </div>
            
            <!-- Security Indicators -->
            <div class="flex flex-wrap justify-center items-center mb-4 gap-1">
                <div class="security-indicator">
                    <i data-lucide="shield-check" class="w-3 h-3 text-green-600"></i>
                    <span class="text-xs font-medium text-green-800 ml-1">Seguro</span>
                </div>
                <div class="security-indicator">
                    <i data-lucide="lock" class="w-3 h-3 text-green-600"></i>
                    <span class="text-xs font-medium text-green-800 ml-1">Criptografado</span>
                </div>
                <div class="security-indicator">
                    <i data-lucide="check-circle" class="w-3 h-3 text-green-600"></i>
                    <span class="text-xs font-medium text-green-800 ml-1">Verificado</span>
                </div>
            </div>
            
            <!-- Payment Status Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 px-4">
                <div class="status-card active" id="payment-step1">
                    <div class="w-16 h-16 payment-gradient rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="credit-card" class="w-8 h-8 text-white"></i>
                    </div>
                    <h3 class="text-base md:text-lg font-bold text-gray-800 mb-2">Validando Pagamento</h3>
                    <p class="text-xs md:text-sm text-gray-600">Verificando informações do DARF</p>
                    <div class="mt-4 h-1 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-green-500 rounded-full shimmer" style="width: 100%;"></div>
                    </div>
                </div>
                
                <div class="status-card" id="payment-step2">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="building-2" class="w-8 h-8 text-blue-600"></i>
                    </div>
                    <h3 class="text-base md:text-lg font-bold text-gray-800 mb-2">Conectando com Banco</h3>
                    <p class="text-xs md:text-sm text-gray-600">Estabelecendo conexão segura</p>
                    <div class="mt-4 h-1 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-500 rounded-full" style="width: 0%;"></div>
                    </div>
                </div>
                
                <div class="status-card" id="payment-step3">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="check-circle" class="w-8 h-8 text-purple-600"></i>
                    </div>
                    <h3 class="text-base md:text-lg font-bold text-gray-800 mb-2">Gerando Código PIX</h3>
                    <p class="text-xs md:text-sm text-gray-600">Preparando forma de pagamento</p>
                    <div class="mt-4 h-1 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-purple-500 rounded-full" style="width: 0%;"></div>
                    </div>
                </div>
            </div>
            
            <!-- Payment Info -->
            <div class="bg-white bg-opacity-90 rounded-xl p-3 shadow-lg border backdrop-blur-sm">
                <div class="flex flex-col items-center justify-center space-y-2 mb-3">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                        <i data-lucide="banknote" class="w-4 h-4 text-green-600"></i>
                    </div>
                    <div class="text-center">
                        <h4 class="text-sm font-bold text-gray-800">Valor do DARF</h4>
                        <p class="text-xl font-bold text-green-600" id="darf-value">R$ 0,00</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-2 text-xs text-gray-600">
                    <div class="flex flex-col items-center p-2 bg-gray-50 rounded-lg">
                        <i data-lucide="calendar" class="w-4 h-4 text-blue-600 mb-1"></i>
                        <span class="text-center">Vencimento: 06/09/2025 12:22:01</span>
                    </div>
                    <div class="flex flex-col items-center p-2 bg-gray-50 rounded-lg">
                        <i data-lucide="file-text" class="w-4 h-4 text-purple-600 mb-1"></i>
                        <span class="text-center">Código: 5952</span>
                    </div>
                    <div class="flex flex-col items-center p-2 bg-gray-50 rounded-lg col-span-2">
                        <i data-lucide="user" class="w-4 h-4 text-orange-600 mb-1"></i>
                        <span class="text-center text-xs" id="user-name-card">Carregando...</span>
                    </div>
                </div>
            </div>
            
        </div>
    </main>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
        
        // Function to populate user data from sessionStorage
        function populateUserData() {
            const userName = sessionStorage.getItem('userName');
            const userCpfFormatted = sessionStorage.getItem('userCpfFormatted');
            
            // Update elements
            const nameHeader = document.getElementById('user-name-header');
            const cpfHeader = document.getElementById('user-cpf-header');
            const nameCard = document.getElementById('user-name-card');
            const darfValue = document.getElementById('darf-value');
            
            if (nameHeader && userName) {
                nameHeader.textContent = userName;
            }
            
            if (cpfHeader && userCpfFormatted) {
                cpfHeader.textContent = `CPF: ${userCpfFormatted}`;
            }
            
            if (nameCard && userName) {
                nameCard.textContent = userName;
            }
            
            // Set a default DARF value
            if (darfValue) {
                darfValue.textContent = 'R$ 147,23';
            }
        }
        
        // Populate data when page loads
        populateUserData();
        
        // Payment step progression
        let currentStep = 1;
        
        function updatePaymentStatus() {
            // Update progress bars
            const steps = ['payment-step1', 'payment-step2', 'payment-step3'];
            
            if (currentStep <= 3) {
                // Activate current step
                document.getElementById(steps[currentStep - 1]).classList.add('active');
                
                // Update progress bar
                const progressBar = document.getElementById(steps[currentStep - 1]).querySelector('.h-full');
                if (progressBar) {
                    progressBar.style.width = '100%';
                }
                
                // Deactivate previous step
                if (currentStep > 1) {
                    document.getElementById(steps[currentStep - 2]).classList.remove('active');
                }
                
                currentStep++;
                
                if (currentStep <= 3) {
                    setTimeout(updatePaymentStatus, 1800);
                }
            }
        }
        
        // Start payment progression
        setTimeout(updatePaymentStatus, 1000);
        
        // Redirect to pagamento.php after processing
        setTimeout(() => {
            window.location.href = 'pagamento.php';
        }, 6000);
        
        // Protection functions
        function showProtectionNotification() {
            const notification = document.getElementById('protection-notification');
            notification.classList.add('show');
            setTimeout(() => {
                notification.classList.remove('show');
            }, 2000);
        }
        
        // Prevent right-click
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            showProtectionNotification();
            return false;
        });
        
        // Prevent text selection
        document.addEventListener('selectstart', function(e) {
            e.preventDefault();
            return false;
        });
        
        // Prevent keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'F12' || 
                (e.ctrlKey && (e.key === 'u' || e.key === 's' || e.key === 'a' || e.key === 'c' || e.key === 'v' || e.key === 'x'))) {
                e.preventDefault();
                showProtectionNotification();
                return false;
            }
        });
        
        // Prevent drag
        document.addEventListener('dragstart', function(e) {
            e.preventDefault();
            return false;
        });
        
        // DevTools detection
        let devtools = { open: false, orientation: null };
        const threshold = 160;
        
        setInterval(() => {
            if (window.outerHeight - window.innerHeight > threshold || 
                window.outerWidth - window.innerWidth > threshold) {
                if (!devtools.open) {
                    devtools.open = true;
                    showProtectionNotification();
                }
            } else {
                devtools.open = false;
            }
        }, 500);
        
        // Dynamic loading texts
        const loadingTexts = [
            'Carregando informações de pagamento...',
            'Verificando dados bancários...',
            'Processando DARF...',
            'Conectando com sistema PIX...',
            'Validando informações fiscais...',
            'Gerando código de pagamento...'
        ];
        
        let textIndex = 0;
        setInterval(() => {
            const textElements = document.querySelectorAll('.loading-text');
            if (textElements[0]) {
                textElements[0].textContent = loadingTexts[textIndex % loadingTexts.length];
                textIndex++;
            }
        }, 2500);
    </script>


</body></html>