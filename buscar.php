<?php
// 1. Inclui o arquivo de conexão para usar a variável $conexao
include 'conexao.php';

// 2. Define o cabeçalho para dizer ao navegador que a resposta é em JSON
header('Content-Type: application/json');

// 3. Consulta SQL para buscar TODAS as multas, ordenadas pela hora de registro (DESC)
// LIMIT 10 é opcional, mas ajuda a não sobrecarregar com muitas multas
$sql = "SELECT placa, cor, valor, hora, status FROM multas ORDER BY hora DESC";

// 4. Executa a consulta
$resultado = $conexao->query($sql);

$multas = array(); // Cria um array vazio para armazenar os resultados

// 5. Verifica se a consulta retornou resultados
if ($resultado->num_rows > 0) {
    // Itera sobre cada linha do resultado
    while($linha = $resultado->fetch_assoc()) {
        // Adiciona a linha (como um array associativo) ao array de multas
        $multas[] = $linha;
    }
}

// 6. Fecha a conexão com o banco de dados
$conexao->close();

// 7. Converte o array de multas para o formato JSON e o imprime na tela (Resposta da API)
echo json_encode($multas);

// Exemplo de saída em JSON: [{"placa":"ABC-1234", "cor":"Preto", ...}, {"placa":"XYZ-5678", ...}]
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Radar de Multas</title>

  <style>
    :root{
      --blue:#273c75;
      --blue-dark:#1a2958;
      --blue-light:#3c8efc;
      --accent:#00a8ff;
      --bg:#f5f6fa;
      --card:#fff;
      --text:#2f3640;
    }

    *{box-sizing:border-box;margin:0;padding:0}
    body{
      font-family:"Segoe UI",Tahoma,Geneva,Verdana,sans-serif;
      background:var(--bg);
      color:var(--text);
      -webkit-font-smoothing:antialiased;
    }

    /* ===== HEADER ===== */
    header{
      background:linear-gradient(135deg,var(--blue),var(--blue-dark));
      color:#fff;
      text-align:center;
      padding:32px 10px 26px;
      box-shadow:0 4px 18px rgba(0,0,0,.15);
    }
    header h1{
      font-size:2.2rem;
      font-weight:800;
      letter-spacing:0.5px;
      text-shadow:0 2px 5px rgba(0,0,0,.25);
    }

    /* ===== NAV ===== */
    nav{
      background:var(--blue-dark);
      display:flex;
      justify-content:center;
      gap:16px;
      flex-wrap:wrap;
      padding:12px 10px;
      box-shadow:0 3px 10px rgba(0,0,0,.1);
    }
    nav a{
      color:#fff;
      text-decoration:none;
      padding:8px 16px;
      border-radius:8px;
      font-weight:600;
      transition:all .2s ease;
      background:transparent;
    }
    nav a:hover{
      background:rgba(255,255,255,0.1);
    }
    /* ativo com azul-claro */
    nav a.active-link{
      background:var(--blue-light);
      color:#fff;
      box-shadow:0 0 10px rgba(60,142,252,.4);
    }

    /* ===== CONTEÚDO ===== */
    .section-wrap{
      min-height:calc(100vh - 160px);
      display:flex;
      align-items:center;
      justify-content:center;
      padding:32px 16px;
    }
    .card{
      background:var(--card);
      border-radius:14px;
      padding:36px 40px;
      width:100%;
      max-width:940px;
      box-shadow:0 6px 22px rgba(0,0,0,.08);
      text-align:center;
    }
    .card h2{
      color:var(--blue);
      font-size:1.8rem;
      margin-bottom:16px;
    }
    .card p{
      margin-bottom:16px;
      line-height:1.6;
    }

    /* ===== BUSCA ===== */
    .busca-row{
      display:flex;
      flex-wrap:wrap;
      gap:10px;
      justify-content:center;
      margin-top:10px;
    }
    input{
      padding:10px 12px;
      border:1px solid #ccc;
      border-radius:8px;
      font-size:15px;
      width:240px;
    }
    .btn{
      padding:10px 16px;
      border:none;
      border-radius:8px;
      font-weight:700;
      cursor:pointer;
      color:#fff;
      background:var(--blue);
      transition:all .15s ease;
    }
    .btn.secondary{background:#6b7280}
    .btn:hover{filter:brightness(1.1)}

    table{
      width:100%;
      border-collapse:collapse;
      margin-top:20px;
    }
    th,td{
      border:1px solid #e3e4e8;
      padding:12px 8px;
      text-align:center;
    }
    th{
      background:var(--blue);
      color:#fff;
      font-weight:700;
    }
    td{background:#fbfcff}
    .pendente{color:#c23616;font-weight:700}

    .loading-wrap{
      display:flex;
      justify-content:center;
      align-items:center;
      gap:10px;
      margin-top:16px;
    }
    .spinner{
      width:32px;
      height:32px;
      border:4px solid rgba(0,0,0,.1);
      border-top-color:var(--blue);
      border-radius:50%;
      animation:spin 1s linear infinite;
    }
    @keyframes spin{to{transform:rotate(360deg)}}

    #mensagem{margin-top:14px;font-weight:700}

    @media(max-width:550px){
      header h1{font-size:1.7rem}
      .card{padding:24px 18px}
      input{width:100%}
    }
  </style>
</head>
<body>

  <header>
    <h1>Radar de Multas</h1>
  </header>

  <nav>
    <a href="#" data-section="inicio" class="active-link">Início</a>
    <a href="#" data-section="buscar">Buscar Veículo</a>
    <a href="#" data-section="multas">Multas</a>
    <a href="#" data-section="sobre">Sobre</a>
  </nav>

  <main>
    <!-- Início -->
    <section id="inicio" class="section-wrap">
      <div class="card">
        <h2>Bem-vindo ao Radar de Multas.</h2>
        <p>Este site faz parte de um projeto do SENAI que integra tecnologias de Internet das Coisas (IoT) com sistemas web.</p>
        <p>Nosso objetivo é demonstrar o uso de sensores e automação na fiscalização de veículos.</p>
        <p><strong>Código de Conduta:</strong> Ética, segurança de dados e transparência no uso das informações coletadas.</p>
      </div>
    </section>

    <!-- Buscar -->
    <section id="buscar" class="section-wrap" style="display:none">
      <div class="card">
        <h2>Buscar Veículo</h2>
        <p>Digite a placa para consultar informações: (simulação):</p>

        <div class="busca-row">
          <input id="placaInput" placeholder="Ex: ABC-1234">
          <button class="btn" id="btnBuscar">Buscar</button>
          <button class="btn secondary" id="btnLimpar">Limpar</button>
        </div>

        <div id="loading" class="loading-wrap" style="display:none">
          <span class="spinner"></span>
          <span>Buscando informações...</span>
        </div>

        <h3 style="color:var(--blue);margin-top:20px;">EXEMPLO: Visualização de dados do sistema.</h3>
        <table id="tabelaExemplo">
          <thead>
            <tr>
              <th>Placa</th><th>Cor</th><th>Valor da Multa</th><th>Hora</th><th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>ABC-1234</td>
              <td>Preto</td>
              <td>R$ 150,00</td>
              <td id="exHora">--:--:--</td>
              <td><span class="pendente">Pendente</span></td>
            </tr>
          </tbody>
        </table>

        <p id="mensagem"></p>
      </div>
    </section>

    <!-- Multas -->
    <section id="multas" class="section-wrap" style="display:none">
      <div class="card">
        <h2>Multas Registradas:</h2>
        <p>No momento, o sistema está conectado apenas a um banco de dados local. Em futuras versões, exibirá todas as multas registradas.</p>
      </div>
    </section>

    <!-- Sobre -->
    <section id="sobre" class="section-wrap" style="display:none">
      <div class="card">
        <h2>Sobre o Projeto.</h2>
        <p>Projeto desenvolvido por Antonio, Leonardo, Pedro e Erik.</p>
        <p>Professor: Luca Papparella.</p>
        <p>Faz uso de Arduino, sensores IoT, Python e banco de dados SQL para controle e visualização das informações de trânsito.</p>
      </div>
    </section>
  </main>

  <script>
    // --- navegação ---
    const navLinks = document.querySelectorAll("nav a");
    const sections = document.querySelectorAll("main section");

    function showSection(name){
      sections.forEach(s=>s.style.display = s.id===name? "flex":"none");
      navLinks.forEach(a=>{
        a.classList.toggle("active-link", a.dataset.section===name);
      });
      window.scrollTo({top:0,behavior:"instant"});
    }

    navLinks.forEach(a=>{
      a.addEventListener("click",e=>{
        e.preventDefault();
        showSection(a.dataset.section);
      });
    });
    showSection("inicio");

    // --- hora dinâmica ---
    function updateHour(){
      const h = document.getElementById("exHora");
      if(!h) return;
      const now = new Date();
      h.textContent = now.toLocaleTimeString("pt-BR",{hour12:false});
    }
    setInterval(updateHour,1000); updateHour();

    // --- busca simulada ---
    const btnBuscar=document.getElementById("btnBuscar"),
          btnLimpar=document.getElementById("btnLimpar"),
          input=document.getElementById("placaInput"),
          tabela=document.getElementById("tabelaExemplo"),
          msg=document.getElementById("mensagem"),
          loading=document.getElementById("loading");

    btnBuscar.addEventListener("click",()=>{
      const valor=input.value.trim().toUpperCase();
      msg.textContent="";
      if(!valor){msg.textContent="⚠️ Digite uma placa para buscar.";return;}
      loading.style.display="flex"; tabela.style.opacity="0.4";
      setTimeout(()=>{
        loading.style.display="none"; tabela.style.opacity="1";
        if(valor!=="ABC-1234"){msg.textContent="🚫 Nenhum veículo encontrado para a placa: "+valor;}
      },1000);
    });
    btnLimpar.addEventListener("click",()=>{
      input.value=""; msg.textContent=""; tabela.style.opacity="1";
    });
  </script>
</body>
</html>