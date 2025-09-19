<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }

$user = $_SESSION['user'];

$produtos = [
  ['id'=>'p1','nome'=>'Teclado Mecânico','preco'=>199.90],
  ['id'=>'p2','nome'=>'Mouse Gamer','preco'=>129.90],
  ['id'=>'p3','nome'=>'Headset','preco'=>249.00],
  ['id'=>'p4','nome'=>'Mousepad','preco'=>39.90],
];

// Cookie do carrinho por usuário  
$cookieName = 'cart_' . $user;

function getCarrinho($cookieName) {
  if (!empty($_COOKIE[$cookieName])) {
    $data = json_decode($_COOKIE[$cookieName], true);
    if (is_array($data)) return $data;
  }
  return []; // id => qtd
}

// Salva carrinho no cookie
function saveCarrinho($cookieName, $carrinho) {
  setcookie($cookieName, json_encode($carrinho), time()+60*60*24*30, '/');
}

$carrinho = getCarrinho($cookieName);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $act = $_POST['act'] ?? '';
  $id  = $_POST['id']  ?? '';
  if ($act === 'add' && $id) {
    $carrinho[$id] = ($carrinho[$id] ?? 0) + 1;
    saveCarrinho($cookieName, $carrinho);
    header('Location: produtos.php'); exit;
  }
  if ($act === 'remove' && $id) {
    if (isset($carrinho[$id])) {
      $carrinho[$id]--;
      if ($carrinho[$id] <= 0) unset($carrinho[$id]);
      saveCarrinho($cookieName, $carrinho);
    }
    header('Location: produtos.php'); exit;
  }
  if ($act === 'clear') {
    $carrinho = [];
    saveCarrinho($cookieName, $carrinho);
    header('Location: produtos.php'); exit;
  }
}

function total($carrinho, $produtos){
  $map = []; foreach($produtos as $p){ $map[$p['id']]=$p; }
  $t=0; foreach($carrinho as $id=>$q){ $t += ($map[$id]['preco'] ?? 0)*$q; }
  return $t;
}
?>
<!doctype html><meta charset="utf-8">
<title>Produtos</title>
<style>
body{font-family:system-ui;margin:2rem}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem}
.card{border:1px solid #ddd;border-radius:10px;padding:1rem}
.price{opacity:.8}
table{border-collapse:collapse;width:100%;margin-top:1rem}
td,th{border:1px solid #ddd;padding:.5rem}
</style>

<p>Bem-vindo(a), <b><?=htmlspecialchars($user)?></b> — <a href="logout.php">Sair</a> — <a href="carrinho.php">Ver carrinho</a></p>
<h1>Produtos</h1>
<div class="grid">
<?php foreach($produtos as $p): ?>
  <div class="card">
    <h3><?=htmlspecialchars($p['nome'])?></h3>
    <p class="price">R$ <?=number_format($p['preco'],2,',','.')?></p>
    <form method="post">
      <input type="hidden" name="act" value="add">
      <input type="hidden" name="id" value="<?=$p['id']?>">
      <button>Adicionar ao carrinho</button>
    </form>
  </div>
<?php endforeach; ?>
</div>

<h2>Carrinho (cookie do cliente)</h2>
<?php if(!$carrinho): ?>
  <p>Seu carrinho está vazio (mas se você sair e voltar, o que tiver guardado no cookie será recarregado!).</p>
<?php else: ?>
  <table>
    <tr><th>Produto</th><th>Qtd</th><th>Preço</th><th>Ação</th></tr>
    <?php
      $map=[]; foreach($produtos as $p){$map[$p['id']]=$p;}
      foreach($carrinho as $id=>$q):
        $nome=$map[$id]['nome']??$id; $preco=$map[$id]['preco']??0;
    ?>
    <tr>
      <td><?=htmlspecialchars($nome)?></td>
      <td><?=$q?></td>
      <td>R$ <?=number_format($preco*$q,2,',','.')?></td>
      <td>
        <form method="post" style="display:inline">
          <input type="hidden" name="act" value="remove">
          <input type="hidden" name="id" value="<?=$id?>">
          <button>Remover 1</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    <tr><th colspan="2">Total</th><th colspan="2">R$ <?=number_format(total($carrinho,$produtos),2,',','.')?></th></tr>
  </table>
  <form method="post"><input type="hidden" name="act" value="clear"><button>Esvaziar</button></form>
<?php endif; ?>
