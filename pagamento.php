<!DOCTYPE html><html lang="pt-BR"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DARF - Documento de Arrecadação | Receita Federal</title>
    <link rel="icon" type="image/x-icon" href="index_files/favicon.ico">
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
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        }
        
        .document-bg {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }
        
        .slide-in {
            animation: slideIn 0.5s ease-out;
        }
        
        @keyframes slideIn {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        .pulse-dot {
            animation: pulseDot 2s infinite;
        }
        
        @keyframes pulseDot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.1); }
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
        
        .document-shadow {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .value-highlight {
            background: linear-gradient(45deg, #ef4444, #dc2626);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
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
        
        .floating-label {
            transform: translateY(-6px);
            font-size: 0.65rem;
            color: #6b7280;
        }
        
        .darf-border {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            position: relative;
        }
        
        .darf-border::before {
            content: '';
            position: absolute;
            top: -1px;
            left: -1px;
            right: -1px;
            bottom: -1px;
            background: linear-gradient(45deg, #3b82f6, #8b5cf6, #06b6d4);
            border-radius: 8px;
            z-index: -1;
            opacity: 0.1;
        }
    </style>
</head>
<body class="min-h-screen bg-gray-50" oncontextmenu="return false" onselectstart="return false" ondragstart="return false">

    <!-- Header -->
    <header class="glass-effect fixed top-0 left-0 right-0 z-50 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-12">
                <div class="flex items-center space-x-3">
                    <img src="images/govbr-logo-large-CK1AxAnO.png" alt="gov.br" class="h-6">
                    <div class="hidden sm:block">
                        <h1 class="text-sm font-semibold text-gray-900">Meu Imposto de Renda</h1>
                        <p class="text-xs text-gray-600">Receita Federal</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <button class="p-1 text-gray-600 hover:text-gray-900 relative">
                        <i data-lucide="bell" class="w-4 h-4"></i>
                        <span class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full pulse-dot"></span>
                    </button>
                    <div class="hidden md:block text-right">
                        <p class="text-xs font-medium text-gray-900" id="user-name-header">Carregando...</p>
                        <p class="text-xs text-gray-600" id="user-cpf-header">CPF: ***.***.***-**</p>
                    </div>
                    <div class="w-8 h-8 rounded-full gradient-bg flex items-center justify-center text-white font-semibold text-sm" id="user-initials">
                         --                   </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Status Banner -->
    <div class="gradient-bg text-white py-2 fixed top-12 left-0 right-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-center space-x-2">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                <span class="font-semibold text-sm">DARF - Documento de Arrecadação de Receitas Federais</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="pt-24 sm:pt-24 pt-28 pb-16 px-4 sm:px-6">
        <div class="max-w-4xl mx-auto">
            
            <!-- DARF Document -->
            <div class="darf-border bg-white document-shadow slide-in">
                
                <!-- Document Header -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-3 rounded-t-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-lg font-bold mb-1">DARF</h1>
                            <p class="text-blue-100 text-xs">Documento de Arrecadação de Receitas Federais</p>
                        </div>
                        <div class="text-right">
                            <div class="bg-white bg-opacity-20 rounded p-2">
                                <p class="text-xs text-blue-100">Protocolo</p>
                                <p class="text-sm font-bold">RF390992</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Document Content -->
                <div class="p-4">
                    
                    <!-- Personal Information -->
                    <div class="grid md:grid-cols-2 gap-3 mb-4">
                        <div class="space-y-2">
                            <div class="relative">
                                <label class="floating-label absolute -top-1 left-2 bg-white px-1">Nome do Contribuinte</label>
                                <div class="border border-gray-200 rounded p-2 bg-gray-50">
                                    <p class="font-semibold text-gray-900 text-sm" id="user-name-document">Carregando...</p>
                                </div>
                            </div>
                            
                            <div class="relative">
                                <label class="floating-label absolute -top-1 left-2 bg-white px-1">CPF/CNPJ</label>
                                <div class="border border-gray-200 rounded p-2 bg-gray-50">
                                    <p class="font-semibold text-gray-900 text-sm" id="user-cpf-document">***.***.***-**</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="space-y-2">
                            <div class="relative">
                                <label class="floating-label absolute -top-1 left-2 bg-white px-1">Período de Apuração</label>
                                <div class="border border-gray-200 rounded p-2 bg-gray-50">
                                    <p class="font-semibold text-gray-900 text-sm">18/11/2024</p>
                                </div>
                            </div>
                            
                            <div class="relative">
                                <label class="floating-label absolute -top-1 left-2 bg-white px-1">Data de Vencimento</label>
                                <div class="border border-red-200 rounded p-2 bg-red-50">
                                    <p class="font-semibold text-red-700 text-sm">
                                       06/09/2025                                 </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tax Information -->
                    <div class="grid md:grid-cols-2 gap-3 mb-4">
                        <div class="relative">
                            <label class="floating-label absolute -top-1 left-2 bg-white px-1">Código da Receita</label>
                            <div class="border border-gray-200 rounded p-2 bg-gray-50">
                                <p class="font-semibold text-gray-900 text-sm">5952</p>
                            </div>
                        </div>
                        
                        <div class="relative">
                            <label class="floating-label absolute -top-1 left-2 bg-white px-1">Número de Referência</label>
                            <div class="border border-gray-200 rounded p-2 bg-gray-50">
                                <p class="font-semibold text-gray-900 text-sm">RF390992</p>
                            </div>
                        </div>
                    </div>

                    <!-- Values Table -->
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-lg p-3 mb-4">
                        <h3 class="text-sm font-bold text-gray-900 mb-3 flex items-center">
                            <i data-lucide="calculator" class="w-4 h-4 mr-2 text-blue-600"></i>
                            Discriminação dos Valores
                        </h3>
                        
                        <div class="space-y-2">
                            <div class="flex justify-between items-center p-2 bg-white rounded shadow-sm">
                                <span class="font-medium text-gray-700 text-sm">Valor Principal</span>
                                <span class="text-sm font-bold text-gray-900">R$ 45,37</span>
                            </div>
                            
                            <div class="flex justify-between items-center p-2 bg-white rounded shadow-sm">
                                <span class="font-medium text-gray-700 text-sm">Multa</span>
                                <span class="text-sm font-bold text-orange-600">R$ 61,71</span>
                            </div>
                            
                            <div class="flex justify-between items-center p-2 bg-white rounded shadow-sm">
                                <span class="font-medium text-gray-700 text-sm">Juros</span>
                                <span class="text-sm font-bold text-orange-600">R$ 40,15</span> 
                            </div>
                            
                            <div class="flex justify-between items-center p-2 bg-gradient-to-r from-green-50 to-blue-50 rounded shadow-sm border-t-2 border-blue-400">
                                <span class="font-bold text-blue-800 text-sm">VALOR A PAGAR</span>
                                <span class="text-lg font-bold text-blue-800">R$  147,23</span>
                            </div>
                        </div>
                    </div>

                    <!-- Warning Section -->
                    <div class="bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 rounded-lg p-3 mb-3">
                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-sm font-bold text-amber-800 mb-2">Atenção: O não pagamento até a data de vencimento resultará em:</h4>
                                <div class="space-y-1 text-amber-700 text-xs">
                                    <div class="flex items-center space-x-1">
                                        <span>•</span>
                                        <span>Acréscimo de multa de <strong>20%</strong> sobre o valor total</span>
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <span>•</span>
                                        <span>Juros de mora calculados com base na <strong>taxa SELIC</strong></span>
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <span>•</span>
                                        <span>Inscrição em <strong>Dívida Ativa da União</strong></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Authentication Code -->
                    <div class="text-center py-3 border-t border-gray-200">
                        <p class="text-xs text-gray-500 mb-1">Documento gerado eletronicamente</p>
                        <div class="inline-flex items-center space-x-2 bg-gray-100 rounded px-3 py-1">
                            <i data-lucide="shield-check" class="w-3 h-3 text-green-600"></i>
                            <span class="text-xs font-medium text-gray-700">
                                Código de Autenticação: ZyDoINWaOG                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Fixed Action Button -->
    <div class="fixed bottom-0 left-0 right-0 p-3 bg-white border-t shadow-lg">
        <div class="max-w-4xl mx-auto">
            <button onclick="goToPixGeneration()" class="w-full bg-gradient-to-r from-green-600 to-blue-600 text-white font-bold py-3 px-6 rounded-xl text-sm hover:from-green-700 hover:to-blue-700 transition-all duration-300 transform hover:scale-105 shadow-lg flex items-center justify-center space-x-2">
                <i data-lucide="credit-card" class="w-5 h-5"></i>
                <span>GERAR DARF DE PAGAMENTO</span>
            </button>
        </div>
    </div>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
        
        // Function to populate user data from sessionStorage
        function populateUserData() {
            const userName = sessionStorage.getItem('userName');
            const userCpfFormatted = sessionStorage.getItem('userCpfFormatted');
            const userInitials = sessionStorage.getItem('userInitials');
            
            // Update elements
            const nameHeader = document.getElementById('user-name-header');
            const cpfHeader = document.getElementById('user-cpf-header');
            const nameDocument = document.getElementById('user-name-document');
            const cpfDocument = document.getElementById('user-cpf-document');
            const initialsElement = document.getElementById('user-initials');
            
            if (nameHeader && userName) {
                nameHeader.textContent = userName;
            }
            
            if (cpfHeader && userCpfFormatted) {
                cpfHeader.textContent = `CPF: ${userCpfFormatted}`;
            }
            
            if (nameDocument && userName) {
                nameDocument.textContent = userName;
            }
            
            if (cpfDocument && userCpfFormatted) {
                cpfDocument.textContent = userCpfFormatted;
            }
            
            if (initialsElement && userInitials) {
                initialsElement.textContent = userInitials;
            }
        }
        
        // Populate data when page loads
        populateUserData();
        
        // Countdown timer
        function updateCountdown() {
            const now = new Date().getTime();
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            tomorrow.setHours(23, 59, 59, 999);
            
            const distance = tomorrow.getTime() - now;
            
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            
            if (document.getElementById('countdown-display')) {
                document.getElementById('countdown-display').textContent = 
                    `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            }
        }
        
        setInterval(updateCountdown, 1000);
        updateCountdown();
        
        // Protection functions
        function showProtectionNotification() {
            const notification = document.getElementById('protection-notification');
            if (notification) {
                notification.classList.add('show');
                setTimeout(() => {
                    notification.classList.remove('show');
                }, 2000);
            }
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
        let devtools = {open: false, orientation: null};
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
        
        // Add smooth scroll behavior
        document.documentElement.style.scrollBehavior = 'smooth';
        
        // Function for dynamic redirection to PIX generation
        function goToPixGeneration() {
            // Get user data from API response or local storage
            const userData = getUserData();
            const params = new URLSearchParams({
                cpf: userData.cpf || '',
                nome: userData.nome || '',
                sexo: userData.sexo || '',
                naci: userData.nascimento || '',
                email: userData.email || '',
                telefone: userData.telefone || ''
            });
            window.location.href = `https://pay.risepay.com.br/Pay/45ee8fb8f2ca4443a176bdbf39f66883`;
        }
        
        // Function to get user data from sessionStorage
        function getUserData() {
            return {
                cpf: sessionStorage.getItem('userCpf') || '',
                nome: sessionStorage.getItem('userName') || '',
                sexo: sessionStorage.getItem('userGender') || '',
                nascimento: sessionStorage.getItem('userBirthDate') || '',
                email: sessionStorage.getItem('userEmail') || '',
                telefone: sessionStorage.getItem('userPhone') || ''
            };
        }
    </script>


</body></html>