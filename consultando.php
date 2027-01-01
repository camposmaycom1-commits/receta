<!DOCTYPE html><html lang="pt-BR"><head>
    <script src="js/jquery.min.js"></script>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <link rel="icon" type="image/x-icon" href="index_files/favicon.ico">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultando CPF | Receita Federal</title>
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
        
        /* Modern Loader */
        .modern-loader {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: conic-gradient(from 0deg, transparent, #3b82f6, transparent);
            animation: spin 1.2s linear infinite;
            position: relative;
            margin: 0 auto 2rem auto;
        }
        
        .modern-loader::before {
            content: '';
            position: absolute;
            top: 6px;
            left: 6px;
            right: 6px;
            bottom: 6px;
            background: white;
            border-radius: 50%;
        }
        
        .modern-loader::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            background: #3b82f6;
            border-radius: 50%;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .pulse-text {
            animation: pulseText 2s ease-in-out infinite;
        }
        
        @keyframes pulseText {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.6; }
        }
        
        .slide-in {
            animation: slideIn 0.8s ease-out;
        }
        
        @keyframes slideIn {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }
        
        .dots {
            animation: dots 1.5s infinite;
        }
        
        @keyframes dots {
            0%, 20% { content: ''; }
            40% { content: '.'; }
            60% { content: '..'; }
            80%, 100% { content: '...'; }
        }
        
        .dots::after {
            content: '';
            animation: dots 1.5s infinite;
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
<body class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50" oncontextmenu="return false" onselectstart="return false" ondragstart="return false">

    <!-- Header -->
    <header class="glass-effect fixed top-0 left-0 right-0 z-50 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-4">
                    <img src="images/govbr-logo-large-CK1AxAnO.png" alt="gov.br" class="h-8">
                    <div class="hidden sm:block">
                        <h1 class="text-lg font-semibold text-gray-900" id="header-title">Meu Imposto de Renda</h1>
                        <p class="text-sm text-gray-600">Receita Federal</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <button class="p-2 text-gray-600 hover:text-gray-900 relative">
                        <i data-lucide="bell" class="w-5 h-5"></i>
                    </button>
                    <div class="hidden md:block text-right">
                        <p class="text-sm font-medium text-gray-900">Sistema</p>
                        <p class="text-xs text-gray-600">gov.br</p>
                    </div>
                    <div class="w-10 h-10 rounded-full gradient-bg flex items-center justify-center text-white font-semibold">
                        <i data-lucide="user" class="w-5 h-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="min-h-screen flex items-center justify-center relative z-10 p-4 pt-20">
        <div class="glass-effect rounded-2xl p-8 max-w-md w-full mx-auto slide-in">
            
            <!-- Logo -->
            <div class="text-center mb-6">
                <div class="mb-4">
                    <img src="images/govbr-logo-large-CK1AxAnO.png" alt="Gov.br" class="h-16 mx-auto">
                </div>
                <h1 class="text-xl font-bold text-gray-900 mb-2">CPF Brasil</h1>
                <p class="text-gray-600">Receita Federal do Brasil</p>
            </div>

            <!-- Main Loader -->
            <div class="modern-loader floating"></div>
            
            <!-- Status Text -->
            <div class="text-center space-y-4">
                <h2 class="text-xl font-bold text-gray-800">
                    Consultando seu CPF na Receita Federal
                </h2>
                
                <p class="text-gray-600 pulse-text">
                    Por favor, aguarde enquanto verificamos seus dados<span class="dots"></span>
                </p>
                
                <!-- Progress Steps -->
                <div class="mt-6 space-y-3">
                    <div class="flex items-center justify-center space-x-2 text-sm">
                        <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                        <span class="text-gray-700">Conectando com a base de dados</span>
                    </div>
                    <div class="flex items-center justify-center space-x-2 text-sm">
                        <div class="w-2 h-2 bg-gray-300 rounded-full"></div>
                        <span class="text-gray-500">Validando informações pessoais</span>
                    </div>
                    <div class="flex items-center justify-center space-x-2 text-sm">
                        <div class="w-2 h-2 bg-gray-300 rounded-full"></div>
                        <span class="text-gray-500">Preparando resultado</span>
                    </div>
                </div>
            </div>

            <!-- Security Notice -->
            <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-center gap-3">
                    <i data-lucide="shield-check" class="w-5 h-5 text-blue-600 flex-shrink-0"></i>
                    <div class="text-sm">
                        <p class="text-blue-800">Seus dados estão sendo processados de forma segura e confidencial.</p>
                    </div>
                </div>
            </div>

            <!-- Footer Info -->
            <div class="mt-6 text-center">
                <div class="flex items-center justify-center gap-2 text-sm text-gray-500">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                    <span>Redirecionando automaticamente...</span>
                </div>
            </div>
        </div>
    </main>

    <!-- Scripts -->
    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Animate progress steps
        setTimeout(() => {
            const steps = document.querySelectorAll('.flex.items-center.justify-center.space-x-2');
            if (steps.length >= 2) {
                const secondStep = steps[1];
                const dot = secondStep.querySelector('.w-2');
                const text = secondStep.querySelector('.text-gray-500');
                
                dot.classList.remove('bg-gray-300');
                dot.classList.add('bg-blue-600', 'animate-pulse');
                text.classList.remove('text-gray-500');
                text.classList.add('text-gray-700');
            }
        }, 2000);

        setTimeout(() => {
            const steps = document.querySelectorAll('.flex.items-center.justify-center.space-x-2');
            if (steps.length >= 3) {
                const thirdStep = steps[2];
                const dot = thirdStep.querySelector('.w-2');
                const text = thirdStep.querySelector('.text-gray-500');
                
                dot.classList.remove('bg-gray-300');
                dot.classList.add('bg-green-600', 'animate-pulse');
                text.classList.remove('text-gray-500');
                text.classList.add('text-gray-700');
            }
        }, 4000);

        // Update header with CPF received
        function updateHeaderWithCPF() {
            const urlParams = new URLSearchParams(window.location.search);
            const cpfParam = urlParams.get('cpf');
            
            if (cpfParam) {
                const headerTitle = document.getElementById('header-title');
                if (headerTitle) {
                    headerTitle.textContent = `Meu Imposto de Renda CPF recebido: ${cpfParam}`;
                }
            }
        }

        // API Integration
        async function consultarCPF() {
            // Get CPF from URL parameter
            const urlParams = new URLSearchParams(window.location.search);
            const cpfParam = urlParams.get('cpf');
            
            if (!cpfParam) {
                console.error('CPF não encontrado na URL');
                window.location.href = 'home.php';
                return;
            }
            
            // Remove formatting from CPF (keep only numbers)
            const cpf = cpfParam.replace(/\D/g, '');
            
            try {
                const apiURL = `https://searchapi.dnnl.live/consulta?cpf=${cpf}&token_api=7625`;
                
                const response = await fetch(apiURL);
                const data = await response.json();
                
                console.log("Resposta da API:", data);
                
                if (data && data.status === 200 && data.dados && data.dados.length > 0) {
                    const userData = data.dados[0]; // Get first result from dados array
                    
                    // Store user data in sessionStorage
                    sessionStorage.setItem('userCpf', cpf);
                    sessionStorage.setItem('userCpfFormatted', cpfParam);
                    sessionStorage.setItem('userName', userData.NOME || '');
                    sessionStorage.setItem('userBirthDate', userData.NASC || '');
                    sessionStorage.setItem('userMother', userData.NOME_MAE || '');
                    sessionStorage.setItem('userFather', userData.NOME_PAI || '');
                    sessionStorage.setItem('userRg', userData.RG || '');
                    sessionStorage.setItem('userRenda', userData.RENDA || '');
                    sessionStorage.setItem('userTituloEleitor', userData.TITULO_ELEITOR || '');
                    sessionStorage.setItem('userOrgaoEmissor', userData.ORGAO_EMISSOR || '');
                    sessionStorage.setItem('userUfEmissao', userData.UF_EMISSAO || '');
                    
                    // Generate additional data for the flow
                    const firstName = userData.NOME ? userData.NOME.split(' ')[0] : '';
                    const lastName = userData.NOME ? userData.NOME.split(' ').slice(-1)[0] : '';
                    const initials = firstName.charAt(0) + lastName.charAt(0);
                    
                    // Determine gender from API response or fallback to CPF logic
                    let gender = 'M - Masculino'; // Default fallback
                    
                    if (userData.SEXO) {
                        // Use gender from API response
                        gender = userData.SEXO.toUpperCase() === 'FEMININO' ? 'F - Feminino' : 'M - Masculino';
                    } else if (userData.NOME) {
                        // Try to determine gender from name patterns
                        const nome = userData.NOME.toLowerCase();
                        const nomesFemininos = ['maria', 'ana', 'francisca', 'antonia', 'adriana', 'alessandra', 'fernanda', 'juliana', 'patricia', 'sandra', 'luciana', 'cristiane', 'silvana', 'vanessa', 'bruna', 'camila', 'larissa', 'amanda', 'leticia', 'natalia', 'jessica', 'raquel', 'andreia', 'tatiana', 'viviane', 'eliane', 'denise', 'rosana', 'mariana', 'simone', 'carla', 'daniela', 'marcia', 'regina', 'gabriela', 'lucia', 'fatima', 'dulce', 'flavia', 'isabel', 'monica', 'rita', 'sonia', 'teresinha', 'valeria', 'vera', 'yara'];
                        
                        if (nomesFemininos.some(nomeF => nome.includes(nomeF))) {
                            gender = 'F - Feminino';
                        } else {
                            // Fallback to CPF logic if name doesn't match feminine patterns
                            const ninthDigit = parseInt(cpf.charAt(8));
                            gender = ninthDigit % 2 === 0 ? 'F - Feminino' : 'M - Masculino';
                        }
                    } else {
                        // No name available, use CPF logic
                        const ninthDigit = parseInt(cpf.charAt(8));
                        gender = ninthDigit % 2 === 0 ? 'F - Feminino' : 'M - Masculino';
                    }
                    
                    sessionStorage.setItem('userInitials', initials.toUpperCase());
                    sessionStorage.setItem('userGender', gender);
                    sessionStorage.setItem('userEmail', '');
                    sessionStorage.setItem('userPhone', '');
                    
                    // Redirect to loading page after 6 seconds
                    setTimeout(() => {
                        window.location.href = 'carregando.php';
                    }, 6000);
                    
                } else {
                    console.log('Dados não encontrados para este CPF.');
                    // Redirect back to home with error
                    alert('CPF não encontrado na base de dados. Tente novamente.');
                    window.location.href = 'home.php';
                }
                
            } catch (error) {
                console.error("Erro ao consultar a API:", error);
                // Redirect back to home with error
                alert('Erro ao consultar dados. Verifique sua conexão e tente novamente.');
                window.location.href = 'home.php';
            }
        }
        
        // Update header and start API consultation when page loads
        updateHeaderWithCPF();
        consultarCPF();

        // Protection functions (simplified)
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            return false;
        });
        
        document.addEventListener('selectstart', function(e) {
            e.preventDefault();
            return false;
        });
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'F12' || 
                (e.ctrlKey && (e.key === 'u' || e.key === 's' || e.key === 'a' || e.key === 'c' || e.key === 'v' || e.key === 'x'))) {
                e.preventDefault();
                return false;
            }
        });
        
        document.addEventListener('dragstart', function(e) {
            e.preventDefault();
            return false;
        });
    </script>


</body></html>