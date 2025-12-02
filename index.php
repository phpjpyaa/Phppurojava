<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔑 Sistema de Tokens - GitHub Pages</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 10px;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }
        
        .mensagem {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
            display: none;
        }
        
        .sucesso {
            background: #d4ffd4;
            color: #155724;
            border: 2px solid #4CAF50;
            display: block;
        }
        
        .erro {
            background: #ffd4d4;
            color: #721c24;
            border: 2px solid #f44336;
            display: block;
        }
        
        .card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
            border: 1px solid #e1e5e9;
        }
        
        .card h2 {
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #dee2e6;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #444;
            font-weight: 600;
        }
        
        input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
        }
        
        input:focus {
            border-color: #667eea;
            outline: none;
        }
        
        button {
            background: #4CAF50;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        button:hover {
            background: #45a049;
        }
        
        .btn-excluir {
            background: #f44336;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
            border: none;
        }
        
        .btn-excluir:hover {
            background: #d32f2f;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th {
            background: #667eea;
            color: white;
            padding: 15px;
            text-align: left;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }
        
        tr:hover {
            background: #f5f5f5;
        }
        
        .vazio {
            text-align: center;
            padding: 40px;
            color: #666;
            font-style: italic;
        }
        
        .total-tokens {
            background: #667eea;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            float: right;
        }
        
        .export-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .btn-export {
            background: #2196F3;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-export:hover {
            background: #0b7dda;
        }
        
        .github-info {
            background: #24292e;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 30px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔑 Sistema de Tokens</h1>
        <p class="subtitle">✅ Funciona 100% no GitHub Pages (JavaScript Puro)</p>
        
        <div id="mensagem" class="mensagem"></div>
        
        <!-- Card de Criação -->
        <div class="card">
            <h2>➕ Criar Novo Token</h2>
            <div class="form-group">
                <label for="nome">👤 Nome do Usuário:</label>
                <input type="text" id="nome" placeholder="Digite o nome">
            </div>
            
            <div class="form-group">
                <label for="dias">📅 Duração (dias):</label>
                <input type="number" id="dias" value="30" min="1" max="365">
            </div>
            
            <button onclick="criarToken()">✅ Criar Token</button>
        </div>
        
        <!-- Card de Tokens -->
        <div class="card">
            <h2>
                📋 Tokens Criados
                <span id="totalTokens" class="total-tokens">0</span>
            </h2>
            
            <div id="tabelaTokens">
                <div class="vazio">
                    📭 Nenhum token criado ainda.<br>
                    Crie seu primeiro token acima!
                </div>
            </div>
            
            <!-- Botões de Exportação -->
            <div class="export-buttons">
                <button class="btn-export" onclick="exportarJSON()">💾 Exportar JSON</button>
                <button class="btn-export" onclick="exportarCSV()">📊 Exportar CSV</button>
                <button class="btn-export" onclick="limparTudo()" style="background: #f44336;">🗑️ Limpar Tudo</button>
            </div>
        </div>
        
        <!-- Informações GitHub -->
        <div class="github-info">
            <h3>🚀 Como hospedar no GitHub:</h3>
            <p>1. Crie um repositório no GitHub</p>
            <p>2. Cole este código em um arquivo <strong>index.html</strong></p>
            <p>3. Ative o GitHub Pages nas configurações</p>
            <p>4. Acesse: <strong>seusuario.github.io/repositorio</strong></p>
        </div>
    </div>

    <script>
        // ==================================================
        // SISTEMA DE TOKENS EM JAVASCRIPT
        // ==================================================
        
        // Array para armazenar os tokens
        let tokens = [];
        
        // Carregar tokens do LocalStorage ao iniciar
        window.onload = function() {
            carregarTokens();
            atualizarTabela();
        };
        
        // Criar novo token
        function criarToken() {
            const nome = document.getElementById('nome').value.trim();
            const dias = parseInt(document.getElementById('dias').value);
            
            if (!nome) {
                mostrarMensagem('❌ Digite um nome!', 'erro');
                return;
            }
            
            if (!dias || dias < 1) {
                mostrarMensagem('❌ Digite uma duração válida!', 'erro');
                return;
            }
            
            const novoToken = {
                id: Date.now(), // ID único baseado no timestamp
                nome: nome,
                dataCriacao: new Date().toLocaleString('pt-BR'),
                dataExpiracao: calcularExpiracao(dias),
                dias: dias,
                ativo: true
            };
            
            tokens.push(novoToken);
            salvarTokens();
            atualizarTabela();
            
            mostrarMensagem(`✅ Token criado para <strong>${nome}</strong> (${dias} dias)`, 'sucesso');
            
            // Limpar campos
            document.getElementById('nome').value = '';
            document.getElementById('dias').value = '30';
            document.getElementById('nome').focus();
        }
        
        // Calcular data de expiração
        function calcularExpiracao(dias) {
            const data = new Date();
            data.setDate(data.getDate() + dias);
            return data.toLocaleString('pt-BR');
        }
        
        // Excluir token
        function excluirToken(id) {
            if (confirm('Tem certeza que deseja excluir este token?')) {
                tokens = tokens.filter(token => token.id !== id);
                salvarTokens();
                atualizarTabela();
                mostrarMensagem('✅ Token excluído!', 'sucesso');
            }
        }
        
        // Atualizar tabela na tela
        function atualizarTabela() {
            const container = document.getElementById('tabelaTokens');
            const totalElement = document.getElementById('totalTokens');
            
            totalElement.textContent = tokens.length;
            
            if (tokens.length === 0) {
                container.innerHTML = `
                    <div class="vazio">
                        📭 Nenhum token criado ainda.<br>
                        Crie seu primeiro token acima!
                    </div>
                `;
                return;
            }
            
            let html = `
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Criação</th>
                            <th>Expiração</th>
                            <th>Dias</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            
            tokens.forEach(token => {
                html += `
                    <tr>
                        <td>#${token.id.toString().slice(-4)}</td>
                        <td><strong>${escapeHTML(token.nome)}</strong></td>
                        <td>${token.dataCriacao}</td>
                        <td>${token.dataExpiracao}</td>
                        <td>${token.dias}</td>
                        <td>
                            <button class="btn-excluir" onclick="excluirToken(${token.id})">
                                🗑️ Excluir
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            container.innerHTML = html;
        }
        
        // Mostrar mensagem
        function mostrarMensagem(texto, tipo) {
            const div = document.getElementById('mensagem');
            div.innerHTML = texto;
            div.className = `mensagem ${tipo}`;
            
            setTimeout(() => {
                div.className = 'mensagem';
                div.innerHTML = '';
            }, 5000);
        }
        
        // Salvar no LocalStorage (persistente)
        function salvarTokens() {
            localStorage.setItem('sistema_tokens', JSON.stringify(tokens));
        }
        
        // Carregar do LocalStorage
        function carregarTokens() {
            const dados = localStorage.getItem('sistema_tokens');
            if (dados) {
                tokens = JSON.parse(dados);
            }
        }
        
        // Exportar para JSON
        function exportarJSON() {
            if (tokens.length === 0) {
                mostrarMensagem('❌ Não há tokens para exportar!', 'erro');
                return;
            }
            
            const dados = JSON.stringify(tokens, null, 2);
            const blob = new Blob([dados], { type: 'application/json' });
            const url = URL.createObjectURL(blob);
            
            const a = document.createElement('a');
            a.href = url;
            a.download = `tokens_${new Date().getTime()}.json`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
            
            mostrarMensagem('✅ Tokens exportados como JSON!', 'sucesso');
        }
        
        // Exportar para CSV
        function exportarCSV() {
            if (tokens.length === 0) {
                mostrarMensagem('❌ Não há tokens para exportar!', 'erro');
                return;
            }
            
            let csv = 'ID,Nome,Data Criação,Data Expiração,Dias\n';
            
            tokens.forEach(token => {
                csv += `${token.id},"${token.nome}","${token.dataCriacao}","${token.dataExpiracao}",${token.dias}\n`;
            });
            
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            
            const a = document.createElement('a');
            a.href = url;
            a.download = `tokens_${new Date().getTime()}.csv`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
            
            mostrarMensagem('✅ Tokens exportados como CSV!', 'sucesso');
        }
        
        // Limpar todos os tokens
        function limparTudo() {
            if (tokens.length === 0) {
                mostrarMensagem('❌ Já não há tokens!', 'erro');
                return;
            }
            
            if (confirm('⚠️ Tem certeza que deseja apagar TODOS os tokens?')) {
                tokens = [];
                localStorage.removeItem('sistema_tokens');
                atualizarTabela();
                mostrarMensagem('✅ Todos os tokens foram apagados!', 'sucesso');
            }
        }
        
        // Função auxiliar para segurança
        function escapeHTML(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>
</html>