<?php
session_start();

define('DB_HOST', 'sql107.infinityfree.com');
define('DB_USER', 'if0_39545749');
define('DB_PASS', '94341170');
define('DB_NAME', 'if0_39545749_gerarcertificatex');

function getDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Erro: " . $conn->connect_error);
    }
    return $conn;
}

$page = $_GET['page'] ?? 'home';

// Processar logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// Processar cadastro
if (isset($_POST['acao']) && $_POST['acao'] === 'cadastrar') {
    $conn = getDB();
    $nome = $conn->real_escape_string($_POST['nome']);
    $email = $conn->real_escape_string($_POST['email']);
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $tipo = $conn->real_escape_string($_POST['tipo']);

    $sql = "INSERT INTO usuarios (nome, email, senha, tipo) VALUES ('$nome', '$email', '$senha', '$tipo')";
    if ($conn->query($sql)) {
        $_SESSION['msg'] = "Cadastro realizado com sucesso!";
    } else {
        $_SESSION['msg'] = "Erro ao cadastrar: " . $conn->error;
    }
    $conn->close();
    header("Location: index.php?page=cadastro");
    exit;
}

// Processar login
if (isset($_POST['acao']) && $_POST['acao'] === 'login') {
    $conn = getDB();
    $email = $conn->real_escape_string($_POST['email']);
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $usuario = $result->fetch_assoc();
        if (password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_tipo'] = $usuario['tipo'];
            $_SESSION['msg'] = "Login realizado com sucesso!";
        } else {
            $_SESSION['msg'] = "Senha incorreta.";
        }
    } else {
        $_SESSION['msg'] = "Usuário não encontrado.";
    }
    $conn->close();
    header("Location: index.php");
    exit;
}

// Processar geração de certificado
if (isset($_POST['gerar_certificado'])) {
    require_once('tcpdf/tcpdf.php');
    
    // Criar novo documento PDF
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    
    // Configurações do documento
    $pdf->SetCreator('Velho Amigo');
    $pdf->SetAuthor('Velho Amigo');
    $pdf->SetTitle('Certificado de Voluntariado');
    $pdf->SetSubject('Certificado');
    $pdf->SetKeywords('Certificado, Voluntariado, Velho Amigo');
    
    // Remover cabeçalho e rodapé padrão
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    
    // Adicionar página
    $pdf->AddPage();
    
    // Conteúdo do certificado
    $html = '
    <style>
        .certificado {
            border: 15px solid #6A3093;
            padding: 20px;
            text-align: center;
        }
        .titulo {
            color: #6A3093;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 30px;
        }
        .texto {
            font-size: 16px;
            margin-bottom: 20px;
        }
        .destaque {
            font-size: 20px;
            font-weight: bold;
            color: #6A3093;
            margin: 30px 0;
        }
        .assinatura {
            margin-top: 50px;
            border-top: 1px solid #6A3093;
            width: 300px;
            margin-left: auto;
            margin-right: auto;
            padding-top: 10px;
        }
    </style>
    
    <div class="certificado">
        <img src="logo.png" width="150">
        <div class="titulo">CERTIFICADO DE VOLUNTARIADO</div>
        <div class="texto">O projeto <strong>Velho Amigo</strong> certifica que</div>
        <div class="destaque">'.$_SESSION['usuario_nome'].'</div>
        <div class="texto">participou como voluntário(a) no programa de acompanhamento a idosos, totalizando</div>
        <div class="destaque">'.rand(10, 100).' horas</div>
        <div class="texto">de dedicação e comprometimento com a causa.</div>
        <div class="texto">São Paulo, '.date('d/m/Y').'</div>
        <div class="assinatura">Coordenação Velho Amigo</div>
    </div>
    ';
    
    // Escrever conteúdo HTML
    $pdf->writeHTML($html, true, false, true, false, '');
    
    // Saída do PDF
    $pdf->Output('certificado_voluntariado.pdf', 'D');
    exit;
}

// Dados fictícios de voluntários
$voluntariosFicticios = [
    [
        'nome' => 'Helena Souza',
        'foto' => 'https://randomuser.me/api/portraits/women/68.jpg',
        'avaliacao' => 5,
        'comentario' => 'Adorei ajudar os idosos, super recomendo!',
        'horas' => 25,
        'email' => 'helena@example.com'
    ],
    [
        'nome' => 'Lucas Fernandes',
        'foto' => 'https://randomuser.me/api/portraits/men/45.jpg',
        'avaliacao' => 4,
        'comentario' => 'Experiência gratificante e emocionante.',
        'horas' => 18,
        'email' => 'lucas@example.com'
    ],
    [
        'nome' => 'Bruna Lima',
        'foto' => 'https://randomuser.me/api/portraits/women/44.jpg',
        'avaliacao' => 5,
        'comentario' => 'Voluntariado mudou minha vida!',
        'horas' => 30,
        'email' => 'bruna@example.com'
    ],
    [
        'nome' => 'Carlos Eduardo',
        'foto' => 'https://randomuser.me/api/portraits/men/32.jpg',
        'avaliacao' => 4,
        'comentario' => 'Aprendi muito com os idosos que ajudo.',
        'horas' => 42,
        'email' => 'carlos@example.com'
    ],
    [
        'nome' => 'Amanda Rocha',
        'foto' => 'https://randomuser.me/api/portraits/women/65.jpg',
        'avaliacao' => 5,
        'comentario' => 'Cada visita é uma nova história.',
        'horas' => 37,
        'email' => 'amanda@example.com'
    ],
    [
        'nome' => 'Ricardo Alves',
        'foto' => 'https://randomuser.me/api/portraits/men/76.jpg',
        'avaliacao' => 3,
        'comentario' => 'Estou começando, mas já amo esse trabalho.',
        'horas' => 12,
        'email' => 'ricardo@example.com'
    ]
];

// Solicitações fictícias
$solicitacoesFicticias = [
    [
        'id' => 1,
        'titulo' => 'Conversa Semanal',
        'descricao' => 'Dona Maria, 78 anos, gostaria de companhia para conversar sobre histórias do passado e ouvir música brasileira antiga.',
        'local' => 'Lar São Francisco - Centro',
        'urgente' => false
    ],
    [
        'id' => 2,
        'titulo' => 'Acompanhamento ao Mercado',
        'descricao' => 'Seu João, 82 anos, precisa de ajuda para fazer compras mensais no supermercado próximo à sua casa.',
        'local' => 'Residencial Primavera - Zona Sul',
        'urgente' => true
    ],
    [
        'id' => 3,
        'titulo' => 'Leitura de Livros',
        'descricao' => 'Dona Clara, 85 anos, com dificuldades de visão, adoraria ouvir capítulos de livros clássicos.',
        'local' => 'Lar da Vovó Feliz - Zona Leste',
        'urgente' => false
    ],
    [
        'id' => 4,
        'titulo' => 'Passeio no Parque',
        'descricao' => 'Seu Antônio, 79 anos, quer fazer caminhadas semanais no parque próximo ao asilo.',
        'local' => 'Asilo Nossa Senhora - Zona Oeste',
        'urgente' => false
    ]
];

function renderStars($count) {
    $stars = '';
    for ($i = 1; $i <= 5; $i++) {
        $stars .= $i <= $count ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
    }
    return $stars;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Velho Amigo</title>

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />

<style>
/* ESTILOS GERAIS */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

body {
  background: #F9F3FF;
  color: #4A2D7A;
  min-height: 100vh;
  line-height: 1.6;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

/* HEADER */
header {
  background: linear-gradient(135deg, #6A3093 0%, #4A2D7A 100%);
  padding: 0.5rem 2rem;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
  position: sticky;
  top: 0;
  z-index: 1000;
}

.header-container {
  max-width: 1200px;
  margin: 0 auto;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
}

.logo {
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 1.5rem;
  font-weight: 700;
  color: #ffffff;
}

.logo img {
  height: 70px;
}

nav {
  display: flex;
  gap: 1rem;
  align-items: center;
}

nav a {
  color: #ffffff;
  text-decoration: none;
  font-weight: 500;
  padding: 0.5rem 1rem;
  border-radius: 50px;
  transition: all 0.3s ease;
}

nav a:hover, nav a.active {
  background-color: rgba(255, 255, 255, 0.15);
}

/* MAIN CONTENT */
main {
  padding: 2rem 0;
}

.section-title {
  text-align: center;
  margin-bottom: 1.5rem;
  color: #6A3093;
  font-size: 2.2rem;
}

.section-subtitle {
  text-align: center;
  color: #8E6BBF;
  margin-bottom: 2rem;
  font-size: 1.1rem;
}

/* PÁGINA HOME */
.hero {
  background: linear-gradient(rgba(106, 48, 147, 0.85), rgba(106, 48, 147, 0.85)),
              url('assets/hero-bg.jpg') center/cover no-repeat;
  min-height: 60vh;
  display: flex;
  align-items: center;
  padding: 2rem;
  border-radius: 12px;
  margin-bottom: 2rem;
  position: relative;
  overflow: hidden;
}

.hero::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(135deg, rgba(106, 48, 147, 0.9) 0%, rgba(74, 45, 122, 0.9) 100%);
}

.hero-content {
  max-width: 600px;
  position: relative;
  z-index: 1;
  color: white;
}

.hero h1 {
  font-size: 2.5rem;
  margin-bottom: 1rem;
  line-height: 1.3;
}

.hero p {
  font-size: 1.1rem;
  margin-bottom: 2rem;
  opacity: 0.9;
}

.btn {
  display: inline-block;
  padding: 0.8rem 1.5rem;
  border-radius: 50px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.3s ease;
  margin-right: 1rem;
  border: none;
  cursor: pointer;
}

.btn-primary {
  background: #D1A3FF;
  color: #4A2D7A;
}

.btn-outline {
  border: 2px solid #ffffff;
  color: #ffffff;
  background: transparent;
}

.btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

/* COMO FUNCIONA */
.como-funciona {
  background: white;
  padding: 3rem 2rem;
  border-radius: 12px;
  margin: 2rem 0;
  box-shadow: 0 4px 10px rgba(106, 48, 147, 0.1);
}

.passos-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 2rem;
  margin-top: 2rem;
}

.passo-card {
  background: white;
  border-radius: 12px;
  padding: 2rem;
  text-align: center;
  transition: all 0.3s ease;
  box-shadow: 0 4px 10px rgba(106, 48, 147, 0.1);
  border-top: 4px solid #D1A3FF;
}

.passo-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(106, 48, 147, 0.15);
}

.passo-icon {
  font-size: 2.5rem;
  color: #6A3093;
  margin-bottom: 1rem;
}

.passo-card h3 {
  color: #6A3093;
  margin-bottom: 1rem;
  font-size: 1.3rem;
}

.passo-card p {
  color: #666;
  line-height: 1.5;
}

/* SOLICITAÇÕES */
.solicitacoes-grid {
  display: grid;
  gap: 1.5rem;
}

.solicitacao-card {
  background: white;
  border-radius: 12px;
  padding: 1.5rem;
  transition: all 0.3s ease;
  box-shadow: 0 4px 10px rgba(106, 48, 147, 0.1);
  border-left: 4px solid #D1A3FF;
}

.solicitacao-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(106, 48, 147, 0.15);
}

.solicitacao-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
}

.solicitacao-title {
  font-size: 1.4rem;
  font-weight: 600;
  color: #6A3093;
}

.solicitacao-urgente {
  background: #FF6B6B;
  color: white;
  padding: 0.3rem 0.8rem;
  border-radius: 50px;
  font-size: 0.8rem;
  font-weight: 600;
}

.solicitacao-desc {
  color: #666;
  margin-bottom: 1rem;
  line-height: 1.5;
}

.solicitacao-local {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  color: #8E6BBF;
  margin-bottom: 1.5rem;
}

.solicitacao-acoes {
  display: flex;
  gap: 1rem;
}

.btn-aceitar {
  background: linear-gradient(to right, #8E6BBF, #6A3093);
  color: white;
  border: none;
  padding: 0.8rem 1.5rem;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  flex: 1;
}

.btn-detalhes {
  background: white;
  color: #6A3093;
  border: 1px solid #D1A3FF;
  padding: 0.8rem 1.5rem;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  flex: 1;
}

.btn-aceitar:hover, .btn-detalhes:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 8px rgba(106, 48, 147, 0.2);
}

/* VOLUNTÁRIOS */
.voluntarios-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 1.5rem;
}

.voluntario-card {
  background: white;
  border-radius: 12px;
  padding: 1.5rem;
  transition: all 0.3s ease;
  box-shadow: 0 4px 10px rgba(106, 48, 147, 0.1);
  text-align: center;
}

.voluntario-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(106, 48, 147, 0.15);
}

.voluntario-img {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  object-fit: cover;
  margin: 0 auto 1rem;
  display: block;
  border: 3px solid #D1A3FF;
}

.voluntario-nome {
  text-align: center;
  font-size: 1.2rem;
  margin-bottom: 0.5rem;
  color: #6A3093;
}

.estrelas {
  color: #FFD700;
  text-align: center;
  margin-bottom: 0.5rem;
}

.voluntario-info {
  text-align: center;
  margin-bottom: 1rem;
  color: #666;
  font-style: italic;
}

.voluntario-stats {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.stat-item {
  text-align: center;
}

.stat-numero {
  font-size: 1.2rem;
  font-weight: 700;
  color: #6A3093;
}

.stat-label {
  font-size: 0.8rem;
  color: #8E6BBF;
}

.btn-contato {
  background: #6A3093;
  color: white;
  border: none;
  padding: 0.6rem 1rem;
  border-radius: 8px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-contato:hover {
  background: #8E6BBF;
}

/* CERTIFICADO */
.certificado-section {
  background: white;
  border-radius: 12px;
  padding: 2rem;
  margin-top: 3rem;
  text-align: center;
  box-shadow: 0 4px 10px rgba(106, 48, 147, 0.1);
  border: 2px dashed #D1A3FF;
  max-width: 800px;
  margin-left: auto;
  margin-right: auto;
}

.certificado-title {
  font-size: 1.8rem;
  margin-bottom: 1.5rem;
  color: #6A3093;
}

.certificado-desc {
  color: #666;
  margin-bottom: 1.5rem;
  max-width: 700px;
  margin-left: auto;
  margin-right: auto;
}

.form-certificado {
  max-width: 500px;
  margin: 0 auto;
}

.form-certificado input {
  width: 100%;
  padding: 0.8rem 1rem;
  margin-bottom: 1rem;
  border-radius: 8px;
  border: 1px solid #D1A3FF;
  background: white;
  color: #4A2D7A;
}

.btn-certificado {
  background: linear-gradient(to right, #8E6BBF, #6A3093);
  color: white;
  border: none;
  padding: 1rem 2rem;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  width: 100%;
}

.btn-certificado:hover {
  background: linear-gradient(to right, #9B7FC8, #7D3C98);
  transform: translateY(-2px);
}

/* FORMULÁRIOS */
.form-container {
  max-width: 500px;
  margin: 2rem auto;
  padding: 2rem;
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(106, 48, 147, 0.1);
}

.form-group {
  margin-bottom: 1.5rem;
}

.form-group label {
  display: block;
  margin-bottom: 0.5rem;
  color: #6A3093;
  font-weight: 500;
}

.form-control {
  width: 100%;
  padding: 0.8rem;
  border-radius: 8px;
  border: 1px solid #D1A3FF;
  background: white;
  color: #4A2D7A;
}

/* FOOTER */
footer {
  background: linear-gradient(135deg, #6A3093 0%, #4A2D7A 100%);
  padding: 2rem;
  text-align: center;
  margin-top: 3rem;
  color: white;
}

.footer-links {
  display: flex;
  justify-content: center;
  gap: 1.5rem;
  margin-bottom: 1.5rem;
  flex-wrap: wrap;
}

.footer-links a {
  color: #D1A3FF;
  text-decoration: none;
  transition: all 0.3s ease;
}

.footer-links a:hover {
  color: #ffffff;
}

/* MENSAGENS */
.alert {
  padding: 1rem;
  border-radius: 8px;
  margin-bottom: 1rem;
  text-align: center;
}

.alert-success {
  background-color: rgba(46, 204, 113, 0.2);
  color: #27ae60;
  border: 1px solid #27ae60;
}

.alert-danger {
  background-color: rgba(231, 76, 60, 0.2);
  color: #e74c3c;
  border: 1px solid #e74c3c;
}

/* RESPONSIVO */
@media (max-width: 768px) {
  .header-container {
    flex-direction: column;
    gap: 1rem;
  }
  
  nav {
    width: 100%;
    justify-content: center;
    flex-wrap: wrap;
  }
  
  .hero h1 {
    font-size: 2rem;
  }
  
  .btn {
    display: block;
    width: 100%;
    margin-bottom: 1rem;
  }
  
  .solicitacao-acoes {
    flex-direction: column;
  }
  
  .btn-aceitar, .btn-detalhes {
    width: 100%;
  }
  
  .passos-grid {
    grid-template-columns: 1fr;
  }
  
  .voluntarios-grid {
    grid-template-columns: 1fr;
  }
}

/* SOBRE */
.sobre-section {
  background: white;
  border-radius: 12px;
  padding: 2rem;
  box-shadow: 0 4px 10px rgba(106, 48, 147, 0.1);
}

.sobre-content {
  display: grid;
  gap: 2rem;
}

.sobre-texto h3 {
  color: #6A3093;
  margin: 1.5rem 0 1rem;
  font-size: 1.3rem;
}

.sobre-texto p {
  margin-bottom: 1rem;
  color: #666;
  line-height: 1.6;
}

.equipe-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 1.5rem;
  margin-top: 1.5rem;
}

.membro-equipe {
  text-align: center;
  background: white;
  padding: 1.5rem;
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(106, 48, 147, 0.1);
  transition: all 0.3s ease;
}

.membro-equipe:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(106, 48, 147, 0.15);
}

.membro-equipe img {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  object-fit: cover;
  margin: 0 auto 1rem;
  border: 3px solid #D1A3FF;
}

.membro-equipe h4 {
  margin-bottom: 0.3rem;
  color: #6A3093;
}

.membro-equipe p {
  color: #8E6BBF;
  font-size: 0.9rem;
}

.ver-mais-container {
  text-align: center;
  margin-top: 2rem;
}
</style>
</head>
<body>

<header>
  <div class="header-container">
    <div class="logo">
      <img src="uploads/logo.png" alt="Velho Amigo" />
      <span>Velho Amigo</span>
    </div>
    <nav>
      <a href="?page=home" class="<?= $page === 'home' ? 'active' : '' ?>">
        <i class="fas fa-home"></i> Home
      </a>
      <a href="?page=voluntarios" class="<?= $page === 'voluntarios' ? 'active' : '' ?>">
        <i class="fas fa-hands-helping"></i> Voluntários
      </a>
      <a href="?page=solicitacoes" class="<?= $page === 'solicitacoes' ? 'active' : '' ?>">
        <i class="fas fa-hand-holding-heart"></i> Solicitações
      </a>
      <a href="?page=sobre" class="<?= $page === 'sobre' ? 'active' : '' ?>">
        <i class="fas fa-info-circle"></i> Sobre
      </a>
      <?php if (isset($_SESSION['usuario_id'])): ?>
        <a href="?page=perfil" class="<?= $page === 'perfil' ? 'active' : '' ?>">
          <i class="fas fa-user"></i> Meu Perfil
        </a>
        <a href="?logout=1">
          <i class="fas fa-sign-out-alt"></i> Sair
        </a>
      <?php else: ?>
        <a href="?page=cadastro" class="<?= $page === 'cadastro' ? 'active' : '' ?>">
          <i class="fas fa-user-plus"></i> Cadastre-se
        </a>
        <a href="?page=login" class="<?= $page === 'login' ? 'active' : '' ?>">
          <i class="fas fa-sign-in-alt"></i> Login
        </a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main class="container">
  <!-- Mensagens -->
  <?php if (isset($_SESSION['msg'])): ?>
    <div class="alert <?= strpos($_SESSION['msg'], 'sucesso') !== false ? 'alert-success' : 'alert-danger' ?>">
      <?= $_SESSION['msg'] ?>
    </div>
    <?php unset($_SESSION['msg']); ?>
  <?php endif; ?>

  <?php if ($page === 'home'): ?>
    <section class="hero">
      <div class="hero-content">
        <h1>Conectando gerações com afeto</h1>
        <p>Uma plataforma que facilita o encontro entre pessoas dispostas a ajudar e idosos que precisam de suporte em atividades do dia a dia.</p>
        <div class="hero-buttons">
          <a href="?page=cadastro" class="btn btn-primary">Quero ser Voluntário</a>
          <a href="?page=cadastro" class="btn btn-outline">Sou uma Instituição</a>
        </div>
      </div>
    </section>

    <!-- Seção Como Funciona -->
    <section class="como-funciona">
      <h2 class="section-title">Como Funciona</h2>
      <p class="section-subtitle">Conectando voluntários a idosos que precisam de companhia</p>
      
      <div class="passos-grid">
        <div class="passo-card">
          <div class="passo-icon">
            <i class="fas fa-home"></i>
          </div>
          <h3>Lares de Idosos</h3>
          <p>Lares de idosos se cadastram na plataforma e registram os idosos que precisam de ajuda.</p>
        </div>
        
        <div class="passo-card">
          <div class="passo-icon">
            <i class="fas fa-tasks"></i>
          </div>
          <h3>Criar Solicitações</h3>
          <p>Os lares criam solicitações de ajuda para atividades específicas, como conversas ou acompanhamento.</p>
        </div>
        
        <div class="passo-card">
          <div class="passo-icon">
            <i class="fas fa-hands-helping"></i>
          </div>
          <h3>Voluntários</h3>
          <p>Voluntários se cadastram, exploram as solicitações e escolhem onde querem ajudar.</p>
        </div>
        
        <div class="passo-card">
          <div class="passo-icon">
            <i class="fas fa-heart"></i>
          </div>
          <h3>Conexões</h3>
          <p>A plataforma conecta voluntários a idosos, criando oportunidades de interação significativa.</p>
        </div>
      </div>
    </section>

    <!-- SOLICITAÇÕES EM DESTAQUE -->
    <section class="solicitacoes-destaque">
      <h2 class="section-title">Solicitações Recentes</h2>
      <p class="section-subtitle">Idosos que precisam de sua ajuda</p>
      
      <div class="solicitacoes-grid">
        <?php foreach (array_slice($solicitacoesFicticias, 0, 3) as $solicitacao): ?>
          <div class="solicitacao-card">
            <div class="solicitacao-header">
              <h3 class="solicitacao-title"><?= htmlspecialchars($solicitacao['titulo']) ?></h3>
              <?php if ($solicitacao['urgente']): ?>
                <span class="solicitacao-urgente">URGENTE</span>
              <?php endif; ?>
            </div>
            <p class="solicitacao-desc"><?= htmlspecialchars($solicitacao['descricao']) ?></p>
            <div class="solicitacao-local">
              <i class="fas fa-map-marker-alt"></i>
              <span><?= htmlspecialchars($solicitacao['local']) ?></span>
            </div>
            <div class="solicitacao-acoes">
              <button class="btn-aceitar" onclick="aceitarSolicitacao(<?= $solicitacao['id'] ?>)">
                <i class="fas fa-hand-holding-heart"></i> Aceitar
              </button>
              <button class="btn-detalhes" onclick="verDetalhes(<?= $solicitacao['id'] ?>)">
                <i class="fas fa-info-circle"></i> Detalhes
              </button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      
      <div class="ver-mais-container">
        <a href="?page=solicitacoes" class="btn btn-primary">Ver todas as solicitações</a>
      </div>
    </section>

  <?php elseif ($page === 'voluntarios'): ?>
    <h2 class="section-title">Nossos Voluntários</h2>
    <p class="section-subtitle">Conheça quem já está fazendo a diferença</p>
    
    <div class="voluntarios-grid">
      <?php foreach ($voluntariosFicticios as $voluntario): ?>
        <div class="voluntario-card">
          <img src="<?= $voluntario['foto'] ?>" alt="<?= htmlspecialchars($voluntario['nome']) ?>" class="voluntario-img">
          <h3 class="voluntario-nome"><?= htmlspecialchars($voluntario['nome']) ?></h3>
          <div class="estrelas"><?= renderStars($voluntario['avaliacao']) ?></div>
          <p class="voluntario-info">"<?= htmlspecialchars($voluntario['comentario']) ?>"</p>
          <div class="voluntario-stats">
            <div class="stat-item">
              <div class="stat-numero"><?= $voluntario['horas'] ?></div>
              <div class="stat-label">horas</div>
            </div>
            <button class="btn-contato" onclick="contatarVoluntario('<?= $voluntario['email'] ?>')">
              <i class="fas fa-envelope"></i> Contatar
            </button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Seção de Certificado -->
    <section class="certificado-section">
      <h2 class="certificado-title"><i class="fas fa-certificate"></i> Gerar Certificado</h2>
      <p class="certificado-desc">
        Voluntários cadastrados podem gerar um certificado comprovando suas horas de voluntariado.
        Preencha os dados abaixo para gerar seu certificado em PDF.
      </p>
      
      <form class="form-certificado" method="POST">
        <input type="hidden" name="gerar_certificado" value="1">
        <input type="email" name="email" placeholder="Seu e-mail cadastrado" required>
        <input type="password" name="senha" placeholder="Sua senha" required>
        <button type="submit" class="btn-certificado">
          <i class="fas fa-file-pdf"></i> Gerar Certificado
        </button>
      </form>
    </section>

  <?php elseif ($page === 'solicitacoes'): ?>
    <h2 class="section-title">Solicitações de Ajuda</h2>
    <p class="section-subtitle">Escolha uma solicitação para ajudar</p>
    
    <div class="solicitacoes-grid">
      <?php foreach ($solicitacoesFicticias as $solicitacao): ?>
        <div class="solicitacao-card">
          <div class="solicitacao-header">
            <h3 class="solicitacao-title"><?= htmlspecialchars($solicitacao['titulo']) ?></h3>
            <?php if ($solicitacao['urgente']): ?>
              <span class="solicitacao-urgente">URGENTE</span>
            <?php endif; ?>
          </div>
          <p class="solicitacao-desc"><?= htmlspecialchars($solicitacao['descricao']) ?></p>
          <div class="solicitacao-local">
            <i class="fas fa-map-marker-alt"></i>
            <span><?= htmlspecialchars($solicitacao['local']) ?></span>
          </div>
          <div class="solicitacao-acoes">
            <button class="btn-aceitar" onclick="aceitarSolicitacao(<?= $solicitacao['id'] ?>)">
              <i class="fas fa-hand-holding-heart"></i> Aceitar
            </button>
            <button class="btn-detalhes" onclick="verDetalhes(<?= $solicitacao['id'] ?>)">
              <i class="fas fa-info-circle"></i> Detalhes
            </button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  <?php elseif ($page === 'sobre'): ?>
    <section class="sobre-section">
      <h2 class="section-title">Sobre o Velho Amigo</h2>
      
      <div class="sobre-content">
        <div class="sobre-texto">
          <h3>Nossa Missão</h3>
          <p>O Velho Amigo é uma plataforma que conecta voluntários a idosos que precisam de companhia e ajuda em atividades do dia a dia. Nosso objetivo é reduzir a solidão na terceira idade e promover a interação entre gerações.</p>
          
          <h3>Como Funciona</h3>
          <p>Instituições que cuidam de idosos cadastram solicitações de ajuda em nossa plataforma. Voluntários podem visualizar essas necessidades e se candidatar para ajudar. Tudo de forma simples, segura e transparente.</p>
          
          <h3>Nossa História</h3>
          <p>Fundado em 2023, o Velho Amigo surgiu da percepção de que muitos idosos em instituições carecem de atenção e companhia, enquanto muitas pessoas gostariam de ajudar mas não sabem como. Criamos esta ponte para conectar essas duas realidades.</p>
        </div>
        
        <div class="sobre-equipe">
          <h3>Nossa Equipe</h3>
          <div class="equipe-grid">
            <div class="membro-equipe">
              <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Ana Silva">
              <h4>Ana Silva</h4>
              <p>Fundadora</p>
            </div>
            <div class="membro-equipe">
              <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="Carlos Mendes">
              <h4>Carlos Mendes</h4>
              <p>Desenvolvedor</p>
            </div>
            <div class="membro-equipe">
              <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Juliana Rocha">
              <h4>Juliana Rocha</h4>
              <p>Coordenadora</p>
            </div>
          </div>
        </div>
      </div>
    </section>

  <?php elseif ($page === 'cadastro' || $page === 'login'): ?>
    <div class="form-container">
      <?php if ($page === 'cadastro'): ?>
        <h2 class="section-title">Cadastre-se</h2>
        <form method="post">
          <input type="hidden" name="acao" value="cadastrar">
          <div class="form-group">
            <label>Nome Completo</label>
            <input type="text" name="nome" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Senha</label>
            <input type="password" name="senha" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Tipo de Cadastro</label>
            <div>
              <label><input type="radio" name="tipo" value="voluntario" checked> Voluntário</label>
              <label><input type="radio" name="tipo" value="instituicao"> Instituição</label>
            </div>
          </div>
          <button type="submit" class="btn btn-primary">Cadastrar</button>
        </form>
        <p style="text-align: center; margin-top: 1rem;">
          Já tem conta? <a href="?page=login">Faça login</a>
        </p>
      <?php else: ?>
        <h2 class="section-title">Login</h2>
        <form method="post">
          <input type="hidden" name="acao" value="login">
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Senha</label>
            <input type="password" name="senha" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary">Entrar</button>
        </form>
        <p style="text-align: center; margin-top: 1rem;">
          Não tem conta? <a href="?page=cadastro">Cadastre-se</a>
        </p>
      <?php endif; ?>
    </div>

  <?php else: ?>
    <h2 class="section-title">Página em Construção</h2>
    <p style="text-align: center;">Estamos trabalhando nesta página. Volte em breve!</p>
  <?php endif; ?>
</main>

<footer>
  <div class="footer-content">
    <div class="footer-links">
      <a href="?page=home">Home</a>
      <a href="?page=voluntarios">Voluntários</a>
      <a href="?page=solicitacoes">Solicitações</a>
      <a href="?page=sobre">Sobre</a>
      <a href="?page=contato">Contato</a>
    </div>
    <p>&copy; <?= date('Y') ?> Velho Amigo. Todos os direitos reservados.</p>
  </div>
</footer>

<script>
// Funções JavaScript para interação
function aceitarSolicitacao(id) {
  alert('Você aceitou a solicitação #' + id + '\n\nO responsável será notificado por e-mail.');
}

function verDetalhes(id) {
  alert('Detalhes da solicitação #' + id + '\n\nEsta funcionalidade será implementada em breve!');
}

function contatarVoluntario(email) {
  alert('Você pode entrar em contato com este voluntário pelo e-mail:\n\n' + email);
}
</script>

</body>
</html>