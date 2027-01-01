<!DOCTYPE html><html lang="pt-BR"><head>
    <script src="js/jquery.min.js"></script>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <link rel="icon" type="image/x-icon" href="https://pagamentododarf.com/favicon.ico">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CPF Brasil | Receita Federal</title>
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
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .error_input {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
        }
        
        .slide-in {
            animation: slideIn 0.8s ease-out;
        }
        
        @keyframes slideIn {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        .floating {
            animation: floating 4s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }
        
        .pulse-glow {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1), 0 0 20px rgba(59, 130, 246, 0.1);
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
        
        .background-pattern {
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(59, 130, 246, 0.4) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(99, 102, 241, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(139, 92, 246, 0.25) 0%, transparent 50%),
                linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
        }
        
        .btn-active {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            transform: translateY(0);
            transition: all 0.3s ease;
        }
        
        .btn-active:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.3);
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
<body class="min-h-screen bg-gradient-to-br from-blue-100 via-indigo-50 to-slate-200 background-pattern" oncontextmenu="return false" onselectstart="return false" ondragstart="return false">



    <!-- Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-1/4 left-1/6 w-48 h-48 bg-blue-300 rounded-full mix-blend-multiply filter blur-2xl opacity-30 animate-pulse"></div>
        <div class="absolute top-3/4 right-1/4 w-36 h-36 bg-indigo-300 rounded-full mix-blend-multiply filter blur-2xl opacity-35 animate-pulse" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-1/3 left-1/2 w-32 h-32 bg-purple-300 rounded-full mix-blend-multiply filter blur-2xl opacity-25 animate-pulse" style="animation-delay: 4s;"></div>
        <div class="absolute top-1/2 right-1/6 w-24 h-24 bg-cyan-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse" style="animation-delay: 1s;"></div>
    </div>

    <!-- Main Container -->
    <div class="min-h-screen flex items-center justify-center relative z-10 p-4">
        <div class="glass-effect rounded-2xl p-8 max-w-md w-full mx-auto slide-in pulse-glow">
            
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="mb-4">
                    <img src="images/govbr-logo-large-CK1AxAnO.png" alt="Gov.br" class="h-16 mx-auto">
                </div>
                <h1 class="text-2xl font-bold text-gray-900 mb-2">CPF Brasil</h1>
                <p class="text-gray-600">Receita Federal do Brasil</p>
            </div>

            <!-- Security Notice -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex items-start gap-3">
                    <i data-lucide="shield-check" class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5"></i>
                    <div class="text-sm">
                        <p class="text-blue-800">Ao prosseguir, você concorda com nossos <span class="font-medium">Termos de Uso</span> e <span class="font-medium">Política de privacidade</span>.</p>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form class="space-y-6" method="get" action="consultando.php" id="xmxexlxaxox" name="xmxexlxaxox" onsubmit="return enviardados();">
                
                <div class="space-y-2">
                    <label for="cpf" class="block text-sm font-medium text-gray-700">
                        Digite seu CPF para acessar
                    </label>
                    
                    <input type="tel" id="cpf" name="cpf" placeholder="000.000.000-00" maxlength="14" class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300" autocomplete="off" value="">
                    
                    <!-- Error Messages -->
                    <div class="space-y-1">
                        <span id="digite_cpf" class="text-sm text-red-600 hidden">
                            Por favor, digite seu CPF.
                        </span>
                        <span id="minimo_cpf" class="text-sm text-red-600 hidden">
                            O CPF deve conter 11 dígitos.
                        </span>
                        <span id="cpf_invalido" class="text-sm text-red-600 hidden">
                            O CPF informado é inválido.
                        </span>
                    </div>
                </div>
                
                <button id="redirecionamento" type="submit" class="w-full py-3 px-6 rounded-lg font-semibold text-white transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-blue-300 btn-active">
                    <span class="flex items-center justify-center gap-2">
                        <i data-lucide="log-in" class="w-5 h-5"></i>
                        ENTRAR COM GOV.BR
                    </span>
                </button>
            </form>

            <!-- Footer Info -->
            <div class="mt-6 text-center">
                <div class="flex items-center justify-center gap-2 text-sm text-gray-500">
                    <i data-lucide="lock" class="w-4 h-4"></i>
                    <span>Conexão segura</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // CPF validation functions
        function trashnumervalidation(value) {
            trashlist = ["111.111.111-11", "222.222.222-22", "333.333.333-33", "444.444.444-44", "555.555.555-55", "666.666.666-66", "777.777.777-77", "888.888.888-88", "999.999.999-99", "000.000.000-00", "123.456.789-99", "987.654.321-11"];
            if (trashlist.includes(value)) {
                return true;
            } else {
                return false;
            }
        }

        function ValidarCPF(strCPF) {
            var Soma;
            var Resto;
            strCPF = strCPF.replace(/\D/g, '');
            Soma = 0;
            if (strCPF == "/^(([0-9]{3}.[0-9]{3}.[0-9]{3}-[0-9]{2})|([0-9]{11}))$/") return false;

            for (i = 1; i <= 9; i++) Soma = Soma + parseInt(strCPF.substring(i - 1, i)) * (11 - i);
            Resto = (Soma * 10) % 11;

            if ((Resto == 10) || (Resto == 11)) Resto = 0;
            if (Resto != parseInt(strCPF.substring(9, 10))) return false;

            Soma = 0;
            for (i = 1; i <= 10; i++) Soma = Soma + parseInt(strCPF.substring(i - 1, i)) * (12 - i);
            Resto = (Soma * 10) % 11;

            if ((Resto == 10) || (Resto == 11)) Resto = 0;
            if (Resto != parseInt(strCPF.substring(10, 11))) return false;
            return true;
        }

        $(document).ready(function() {
            // CPF mask implementation
            $('#cpf').on('input', function() {
                let value = this.value.replace(/\D/g, ''); // Remove non-digits
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                this.value = value;
            });
            
            // CPF validation on blur
            $("#cpf").blur(function() {
                var teste = ValidarCPF($(this).val());
                var cpf = $("#cpf").val();
                
                if (teste && trashnumervalidation(cpf) == false) {
                    $('#cpf_invalido').addClass('hidden');
                    $('#cpf').removeClass("error_input");
                } else if (cpf.replace(/\D/g, '').length >= 11) {
                    $('#cpf_invalido').removeClass('hidden');
                    $('#cpf').addClass("error_input");
                }
            });
        });
        
        // Form validation
        function enviardados(){
            const cpfValue = document.xmxexlxaxox.cpf.value;
            const cpfNumbers = cpfValue.replace(/\D/g, ''); // Get only numbers
            
            if(cpfValue == "") {
                $('#digite_cpf').removeClass('hidden');
                $('#cpf').addClass("error_input");
                return false;
            } else {
                $('#digite_cpf').addClass('hidden');
                $('#cpf').removeClass("error_input");
            }
            
            if(cpfNumbers.length < 11) {
                $('#minimo_cpf').removeClass('hidden');
                $('#cpf').addClass("error_input");
                return false;
            } else {
                $('#minimo_cpf').addClass('hidden');
                $('#cpf').removeClass("error_input");
            }

            // Additional CPF validation
            if(!ValidarCPF(cpfValue) || trashnumervalidation(cpfValue)) {
                $('#cpf_invalido').removeClass('hidden');
                $('#cpf').addClass("error_input");
                return false;
            } else {
                $('#cpf_invalido').addClass('hidden');
                $('#cpf').removeClass("error_input");
            }

            return true;
        }

        // Protection functions (simplified - no notifications)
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
        
        // Prevent touch events for inputs
        $('input, textarea, button, a, select').off('touchstart mousedown').on('touchstart mousedown', function(e) {
            e.stopPropagation();
        });
    </script>


</body></html>