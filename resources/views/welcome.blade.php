<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechHub - Gestão de Projetos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Efeito de brilho no fundo */
        .glow {
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(249,115,22,0.15) 0%, rgba(0,0,0,0) 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: -1;
        }
    </style>
</head>
<body class="bg-gray-900 text-white font-sans antialiased selection:bg-orange-500 selection:text-white">

    <div class="glow"></div>

    <nav class="container mx-auto px-6 py-6 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <span class="text-xl font-bold tracking-wide">TechHub</span>
        </div>
        <div>
            <a href="/admin" class="text-sm font-semibold text-gray-300 hover:text-white transition mr-4">Login</a>
            <a href="/admin/register" class="bg-orange-600 hover:bg-orange-500 text-white px-5 py-2 rounded-full font-medium transition shadow-lg shadow-orange-500/20">
                Começar Agora
            </a>
        </div>
    </nav>

    <main class="container mx-auto px-6 mt-16 text-center relative z-10">
        <span class="inline-block py-1 px-3 rounded-full bg-gray-800 border border-gray-700 text-orange-400 text-xs font-semibold mb-6 uppercase tracking-wider">
            Versão 1.0 Disponível
        </span>
        
        <h1 class="text-5xl md:text-7xl font-extrabold leading-tight mb-6">
            Gerencie seus Squads <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-red-500">sem dor de cabeça.</span>
        </h1>
        
        <p class="text-lg md:text-xl text-gray-400 mb-10 max-w-2xl mx-auto">
            O sistema definitivo para controlar Backlogs, Changelogs e Equipes de desenvolvimento. Simples, rápido e feito para Devs.
        </p>

        <div class="flex flex-col md:flex-row justify-center gap-4">
            <a href="/admin" class="px-8 py-4 bg-white text-gray-900 font-bold rounded-lg hover:bg-gray-100 transition flex items-center justify-center gap-2">
                Acessar Painel
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
            <a href="#features" class="px-8 py-4 bg-gray-800 border border-gray-700 text-white font-bold rounded-lg hover:bg-gray-700 transition">
                Ver Recursos
            </a>
        </div>
    </main>

    <section id="features" class="container mx-auto px-6 py-24 mt-12">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="p-8 bg-gray-800/50 border border-gray-700 rounded-2xl hover:border-orange-500/50 transition duration-300">
                <div class="w-12 h-12 bg-gray-900 rounded-xl flex items-center justify-center mb-6 text-orange-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <h3 class="text-xl font-bold mb-3">Organize Squads</h3>
                <p class="text-gray-400 leading-relaxed">Defina times, áreas e stakeholders. Saiba exatamente quem é responsável pelo que.</p>
            </div>

            <div class="p-8 bg-gray-800/50 border border-gray-700 rounded-2xl hover:border-orange-500/50 transition duration-300">
                <div class="w-12 h-12 bg-gray-900 rounded-xl flex items-center justify-center mb-6 text-orange-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </div>
                <h3 class="text-xl font-bold mb-3">Backlog & Tarefas</h3>
                <p class="text-gray-400 leading-relaxed">Mantenha o controle total das tarefas pendentes, bugs e novas funcionalidades.</p>
            </div>

            <div class="p-8 bg-gray-800/50 border border-gray-700 rounded-2xl hover:border-orange-500/50 transition duration-300">
                <div class="w-12 h-12 bg-gray-900 rounded-xl flex items-center justify-center mb-6 text-orange-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h3 class="text-xl font-bold mb-3">Changelogs Reais</h3>
                <p class="text-gray-400 leading-relaxed">Gere históricos de versão automaticamente vinculados às tarefas do backlog.</p>
            </div>
        </div>
    </section>

    <footer class="text-center py-8 text-gray-600 text-sm">
        &copy; 2026 TechHub System. Todos os direitos reservados.
    </footer>

</body>
</html>