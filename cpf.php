<!DOCTYPE html><html lang="pt-BR"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regularização Fiscal | Receita Federal do Brasil</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .alert-gradient {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
        }
        
        .warning-gradient {
            background: linear-gradient(135deg, #feca57 0%, #ff9ff3 100%);
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        .slide-in {
            animation: slideIn 0.5s ease-out;
        }
        
        @keyframes slideIn {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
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
        
        .countdown {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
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
    </style>
</head>
<body class="min-h-screen bg-gray-50" oncontextmenu="return false" onselectstart="return false" ondragstart="return false">

    <!-- Header compacto -->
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
                    <div class="hidden md:block text-right">
                        <p class="text-xs font-medium text-gray-900" id="user-name-header">Carregando...</p>
                        <p class="text-xs text-gray-600" id="user-cpf-header">CPF: ***.***.***-**</p>

                        


                    </div>
                    <div class="w-8 h-8 rounded-full gradient-bg flex items-center justify-center text-white font-semibold text-sm">
                        CM                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Status crítico banner compacto -->
    <div class="alert-gradient text-white py-2 fixed top-12 left-0 right-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-center space-x-2">
                <span class="font-semibold text-sm">STATUS CRÍTICO: REGULARIZAÇÃO NECESSÁRIA</span>
            </div>
        </div>
    </div>

    <!-- Container principal -->
    <main class="pt-20 pb-14 px-4 sm:px-6">
        <div class="max-w-4xl mx-auto">
            
            <!-- Card principal do usuário - compacto -->
            <div class="glass-effect rounded-2xl p-4 mb-4 slide-in">
                <div class="text-center mb-4">
                    <div class="w-16 h-16 rounded-full gradient-bg mx-auto mb-2 flex items-center justify-center text-white text-lg font-bold floating" id="user-initials">
                        --                      </div>
                    <h1 class="text-xl font-bold text-gray-900 mb-1" id="user-name-main">Carregando nome...</h1>
                </div>
                
                <div class="grid md:grid-cols-2 gap-3">
                    <div class="space-y-2">
                        <div class="flex items-center space-x-2 p-2 bg-white rounded-lg shadow-sm">
                            <i data-lucide="calendar" class="w-4 h-4 text-blue-600"></i>
                            <div>
                                <p class="text-xs text-gray-600">Data de Nascimento</p>
                                <p class="font-semibold text-sm" id="user-birth-date">--/--/----</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-2 p-2 bg-white rounded-lg shadow-sm">
                            <i data-lucide="user" class="w-4 h-4 text-purple-600"></i>
                            <div>
                                <p class="text-xs text-gray-600">Multa</p>
                                <p class="font-semibold text-sm">Até 150%</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <div class="flex items-center space-x-2 p-2 bg-white rounded-lg shadow-sm">
                            <i data-lucide="users" class="w-4 h-4 text-green-600"></i>
                            <div>
                                <p class="text-xs text-gray-600">Sexo</p>
                                <p class="font-semibold text-sm" id="user-gender">Carregando...</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-2 p-2 bg-red-50 rounded-lg border border-red-200">
                            <i data-lucide="alert-circle" class="w-4 h-4 text-red-600"></i>
                            <div>
                                <p class="text-xs text-red-600">CPF (SUSPENSO)</p>
                                <p class="font-semibold text-red-700 text-sm" id="user-cpf-main">***.***.***-**</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Informações do protocolo compactas -->
                <div class="mt-4 p-3 bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl border border-blue-200">
                    <div class="grid md:grid-cols-3 gap-2 text-center">
                        <div>
                            <p class="text-xs text-gray-600">Protocolo</p>
                            <p class="text-sm font-bold text-blue-700">CTPS852795</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600">Prazo Final</p>
                            <p class="text-sm font-bold countdown">28/05/2025</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600">Status</p>
                            <p class="text-sm font-bold text-red-600">CRÍTICO</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cards de alertas compactos -->
            <div class="grid lg:grid-cols-2 gap-4 mb-4">
                
                <!-- Card de irregularidade compacto -->
                <div class="bg-white rounded-2xl p-4 shadow-lg border-l-4 border-orange-500 slide-in">
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i data-lucide="file-x" class="w-4 h-4 text-orange-600"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm font-bold text-gray-900 mb-2">Irregularidade Detectada</h3>
                            <p class="text-xs text-gray-600 mb-2">
                                Identificamos problemas graves na sua <strong>Declaração do Imposto de Renda 2023</strong>:
                            </p>
                            <ul class="space-y-1 text-xs text-gray-600">
                                <li class="flex items-center space-x-1">
                                    <i data-lucide="x-circle" class="w-3 h-3 text-red-500"></i>
                                    <span>Dados inconsistentes na declaração</span>
                                </li>
                                <li class="flex items-center space-x-1">
                                    <i data-lucide="clock" class="w-3 h-3 text-red-500"></i>
                                    <span>Atraso na entrega obrigatória</span>
                                </li>
                            </ul>
                            <div class="mt-2 p-2 bg-orange-50 rounded">
                                <p class="text-xs text-orange-800">
                                    <strong>Base Legal:</strong> Art. 1º da Lei nº 9.430/1996
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card de consequências compacto -->
                <div class="bg-white rounded-2xl p-4 shadow-lg border-l-4 border-red-500 slide-in">
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i data-lucide="shield-alert" class="w-4 h-4 text-red-600"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm font-bold text-gray-900 mb-2">Consequências Imediatas</h3>
                            <div class="space-y-1">
                                <div class="flex items-center space-x-2 p-1 bg-red-50 rounded">
                                    <i data-lucide="credit-card" class="w-3 h-3 text-red-600"></i>
                                    <span class="text-xs font-medium">Multa até <strong>150%</strong></span>
                                </div>
                                <div class="flex items-center space-x-2 p-1 bg-red-50 rounded">
                                    <i data-lucide="lock" class="w-3 h-3 text-red-600"></i>
                                    <span class="text-xs font-medium">Bloqueio completo do CPF</span>
                                </div>
                                <div class="flex items-center space-x-2 p-1 bg-red-50 rounded">
                                    <i data-lucide="hand" class="w-3 h-3 text-red-600"></i>
                                    <span class="text-xs font-medium">Suspensão de benefícios</span>
                                </div>
                                <div class="flex items-center space-x-2 p-1 bg-red-50 rounded">
                                    <i data-lucide="building-2" class="w-3 h-3 text-red-600"></i>
                                    <span class="text-xs font-medium">Restrições bancárias</span>
                                </div>
                                <div class="flex items-center space-x-2 p-1 bg-red-50 rounded">
                                    <i data-lucide="file-text" class="w-3 h-3 text-red-600"></i>
                                    <span class="text-xs font-medium">Bloqueio de documentos</span>
                                </div>
                                <div class="flex items-center space-x-2 p-1 bg-red-50 rounded">
                                    <i data-lucide="trending-down" class="w-3 h-3 text-red-600"></i>
                                    <span class="text-xs font-medium">Inclusão no SERASA</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Countdown timer compacto -->
            <div class="glass-effect rounded-2xl p-4 mb-4 text-center">
                <h3 class="text-sm font-bold text-gray-900 mb-2">Tempo Restante para Regularização</h3>
                <div id="countdown" class="flex justify-center space-x-3 text-xl font-bold">
                    <div class="text-center">
                        <div id="hours" class="countdown">00</div>
                        <div class="text-xs text-gray-600">Horas</div>
                    </div>
                    <div class="text-center">
                        <div id="minutes" class="countdown">00</div>
                        <div class="text-xs text-gray-600">Minutos</div>
                    </div>
                    <div class="text-center">
                        <div id="seconds" class="countdown">00</div>
                        <div class="text-xs text-gray-600">Segundos</div>
                    </div>
                </div>
            </div>

        </div>
    </main>
<!-- Botão para ir para verificando.php com todos os dados -->
<div class="fixed bottom-0 left-0 right-0 p-3 bg-white border-t shadow-lg">
    <div class="max-w-4xl mx-auto">
        <button onclick="goToVerification()" class="w-full bg-gradient-to-r from-green-600 to-blue-600 text-white font-bold py-3 px-6 rounded-xl text-sm hover:from-green-700 hover:to-blue-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
            <i data-lucide="shield-check" class="w-5 h-5 inline mr-2"></i>
            REGULARIZAR AGORA
        </button>
    </div>
</div>
    
    <script>
        // Inicializar ícones Lucide
        lucide.createIcons();
        
        // Function to populate user data from sessionStorage
        function populateUserData() {
            const userName = sessionStorage.getItem('userName');
            const userCpfFormatted = sessionStorage.getItem('userCpfFormatted');
            const userBirthDate = sessionStorage.getItem('userBirthDate');
            const userInitials = sessionStorage.getItem('userInitials');
            
            // Update header elements
            const nameHeader = document.getElementById('user-name-header');
            const cpfHeader = document.getElementById('user-cpf-header');
            const nameMain = document.getElementById('user-name-main');
            const cpfMain = document.getElementById('user-cpf-main');
            const birthDate = document.getElementById('user-birth-date');
            const gender = document.getElementById('user-gender');
            const initialsElement = document.getElementById('user-initials');
            
            if (nameHeader && userName) {
                nameHeader.textContent = userName;
            }
            
            if (cpfHeader && userCpfFormatted) {
                cpfHeader.textContent = `CPF: ${userCpfFormatted}`;
            }
            
            if (nameMain && userName) {
                nameMain.textContent = userName;
            }
            
            if (cpfMain && userCpfFormatted) {
                cpfMain.textContent = userCpfFormatted;
            }
            
            if (birthDate && userBirthDate) {
                // Format birth date if needed
                birthDate.textContent = userBirthDate;
            }
            
            if (gender) {
                const userGender = sessionStorage.getItem('userGender');
                gender.textContent = userGender || 'Não informado';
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
            
            document.getElementById('hours').textContent = hours.toString().padStart(2, '0');
            document.getElementById('minutes').textContent = minutes.toString().padStart(2, '0');
            document.getElementById('seconds').textContent = seconds.toString().padStart(2, '0');
        }
        
        setInterval(updateCountdown, 1000);
        updateCountdown();
        
        // Proteção contra clique direito e seleção
        function showProtectionNotification() {
            const notification = document.getElementById('protection-notification');
            if (notification) {
                notification.classList.add('show');
                setTimeout(() => {
                    notification.classList.remove('show');
                }, 2000);
            }
        }
        
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            showProtectionNotification();
            return false;
        });
        
        document.addEventListener('selectstart', function(e) {
            e.preventDefault();
            return false;
        });
        
        document.addEventListener('keydown', function(e) {
            // Bloquear F12, Ctrl+U, Ctrl+S, etc.
            if (e.key === 'F12' || 
                (e.ctrlKey && (e.key === 'u' || e.key === 's' || e.key === 'a' || e.key === 'c' || e.key === 'v' || e.key === 'x'))) {
                e.preventDefault();
                showProtectionNotification();
                return false;
            }
        });
        
        // Proteção contra drag
        document.addEventListener('dragstart', function(e) {
            e.preventDefault();
            return false;
        });
        
        // Detectar DevTools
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
        
        // Function for dynamic redirection to verification
        function goToVerification() {
            // Get user data from API response or local storage
            const userData = getUserData();
            const params = new URLSearchParams({
                cpf: userData.cpf || '',
                nome: userData.nome || '',
                sexo: userData.sexo || '',
                nasc: userData.nascimento || '',
                email: userData.email || '',
                telefone: userData.telefone || ''
            });
            window.location.href = `verificando.php?${params.toString()}`;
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