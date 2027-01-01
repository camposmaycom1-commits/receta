<!DOCTYPE html><html lang="pt-BR"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processando Regularização | Receita Federal</title>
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
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .processing-gradient {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        }
        
        /* Modern Loader */
        .modern-loader {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: conic-gradient(from 0deg, transparent, #4f46e5, transparent);
            animation: spin 1.5s linear infinite;
            position: relative;
            margin: 0 auto 2rem auto;
        }
        
        .modern-loader::before {
            content: '';
            position: absolute;
            top: 4px;
            left: 4px;
            right: 4px;
            bottom: 4px;
            background: white;
            border-radius: 50%;
        }
        
        .modern-loader::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 16px;
            height: 16px;
            background: #4f46e5;
            border-radius: 50%;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Progress Bar */
        .progress-container {
            width: 100%;
            max-width: 350px;
            height: 6px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            margin: 0 auto;
        }
        
        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #4f46e5, #7c3aed, #06b6d4);
            border-radius: 10px;
            animation: progress 5s ease-in-out;
            transform-origin: left;
        }
        
        @keyframes progress {
            0% { transform: scaleX(0); }
            100% { transform: scaleX(1); }
        }
        
        /* Text Animation */
        .fade-text {
            animation: fadeInOut 3s ease-in-out infinite;
        }
        
        @keyframes fadeInOut {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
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
        
        /* Status Steps */
        .status-step {
            opacity: 0.6;
            transition: all 0.8s ease;
        }
        
        .status-step.active {
            opacity: 1;
            transform: scale(1.02);
        }
        
        .status-step.completed {
            opacity: 1;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50" oncontextmenu="return false" onselectstart="return false" ondragstart="return false">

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
                    </button>
                    <div class="hidden md:block text-right">
                        <p class="text-sm font-medium text-gray-900" id="user-name-header">Carregando...<br></p>
                        <p class="text-xs text-gray-600" id="user-cpf-header">CPF: ***.***.***-**<br> </p>
                    </div>
  
  
                    <div class="w-10 h-10 rounded-full gradient-bg flex items-center justify-center text-white font-semibold" id="user-initials">
                        --<br>                   </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Loading Area -->
    <main class="px-4 pt-20 pb-8 relative overflow-y-auto">
        <div class="text-center max-w-4xl w-full mx-auto">
            
            <!-- Main Loader -->
            <div class="modern-loader"></div>
            
            <!-- Status Text -->
            <div class="mb-4">
                <h1 class="text-xl md:text-3xl lg:text-4xl font-bold text-gray-800 mb-2">
                    Processando Regularização
                </h1>
                <p class="text-sm md:text-lg text-gray-600 mb-2 fade-text">
                    Carregando informações pessoais...
                </p>
                <p class="text-xs md:text-sm text-gray-500 fade-text">
                    Aguarde alguns instantes
                </p>
            </div>
            
            <!-- Progress Bar -->
            <div class="progress-container mb-4">
                <div class="progress-bar"></div>
            </div>
            
            <!-- Status Steps -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
                <div class="status-step active" id="step1">
                    <div class="bg-white rounded-xl p-4 shadow-lg border">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i data-lucide="user-check" class="w-5 h-5 text-blue-600"></i>
                        </div>
                        <h3 class="text-sm md:text-base font-semibold text-gray-800 mb-1">Verificando Identidade</h3>
                        <p class="text-xs md:text-sm text-gray-600">Validando dados pessoais</p>
                    </div>
                </div>
                
                <div class="status-step" id="step2">
                    <div class="bg-white rounded-xl p-4 shadow-lg border">
                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i data-lucide="file-search" class="w-5 h-5 text-purple-600"></i>
                        </div>
                        <h3 class="text-sm md:text-base font-semibold text-gray-800 mb-1">Analisando Situação</h3>
                        <p class="text-xs md:text-sm text-gray-600">Verificando irregularidades</p>
                    </div>
                </div>
                
                <div class="status-step" id="step3">
                    <div class="bg-white rounded-xl p-4 shadow-lg border">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i data-lucide="shield-check" class="w-5 h-5 text-green-600"></i>
                        </div>
                        <h3 class="text-sm md:text-base font-semibold text-gray-800 mb-1">Preparando Solução</h3>
                        <p class="text-xs md:text-sm text-gray-600">Definindo próximas etapas</p>
                    </div>
                </div>
            </div>
            
            <!-- Security Notice -->
            <div class="bg-white bg-opacity-90 rounded-xl p-4 shadow-lg border backdrop-blur-sm">
                <div class="flex flex-col md:flex-row items-center justify-center space-y-2 md:space-y-0 md:space-x-3 mb-3">
                    <i data-lucide="shield" class="w-5 h-5 text-green-600"></i>
                    <span class="text-sm md:text-base font-semibold text-gray-800">Conexão Segura</span>
                </div>
                <p class="text-xs md:text-sm text-gray-600 text-center">
                    Seus dados estão sendo processados com segurança através de conexão criptografada.
                    Este processo é necessário para sua regularização fiscal.
                </p>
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
            const userInitials = sessionStorage.getItem('userInitials');
            
            // Update header elements
            const nameHeader = document.getElementById('user-name-header');
            const cpfHeader = document.getElementById('user-cpf-header');
            const initialsElement = document.getElementById('user-initials');
            
            if (nameHeader && userName) {
                nameHeader.textContent = userName + '\n';
            }
            
            if (cpfHeader && userCpfFormatted) {
                cpfHeader.textContent = `CPF: ${userCpfFormatted}\n `;
            }
            
            if (initialsElement && userInitials) {
                initialsElement.textContent = userInitials + '\n';
            }
        }
        
        // Populate data when page loads
        populateUserData();
        
        // Status progression animation
        let currentStep = 1;
        
        function updateStatus() {
            // Activate current step
            document.getElementById(`step${currentStep}`).classList.add('active');
            
            // Mark previous steps as completed
            for (let i = 1; i < currentStep; i++) {
                document.getElementById(`step${i}`).classList.add('completed');
                document.getElementById(`step${i}`).classList.remove('active');
            }
            
            currentStep++;
            
            if (currentStep <= 3) {
                setTimeout(updateStatus, 1500);
            }
        }
        
        // Start status progression
        setTimeout(updateStatus, 1000);
        
        // Redirect to cpf.php after loading animation
        setTimeout(() => {
            window.location.href = 'cpf.php';
        }, 6000);
        
        // AJAX Status Update (original functionality)
        setInterval(function() {
            $.ajax({
                url: "atualizar_status.php",
                method: "POST"
            });
        }, 3000);
        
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
        
        // Add some randomness to loading time display
        const loadingTexts = [
            'Carregando informações pessoais...',
            'Verificando dados fiscais...',
            'Processando regularização...',
            'Conectando com servidor seguro...',
            'Validando documentos...'
        ];
        
        let textIndex = 0;
        setInterval(() => {
            const textElements = document.querySelectorAll('.fade-text');
            if (textElements[0]) {
                textElements[0].textContent = loadingTexts[textIndex % loadingTexts.length];
                textIndex++;
            }
        }, 2000);
    </script>


</body></html>